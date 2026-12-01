import { createServer } from 'node:http';
import { DatabaseSync } from 'node:sqlite';
import { readFile } from 'node:fs/promises';
import { randomUUID } from 'node:crypto';
import { pathToFileURL } from 'node:url';
const statuses=['todo','doing','done'];
class HttpError extends Error {constructor(status,message){super(message);this.status=status;}}
function validate(input){if(!input||typeof input.title!=='string'||!input.title.trim()||input.title.trim().length>120||!statuses.includes(input.status))throw new HttpError(400,'Invalid title or status');return {title:input.title.trim(),status:input.status};}
async function readJson(req){if(!/^application\/json(?:;|$)/i.test(req.headers['content-type']||''))throw new HttpError(415,'Use application/json');let size=0;const chunks=[];for await(const chunk of req){size+=chunk.length;if(size>16384)throw new HttpError(413,'Body too large');chunks.push(chunk);}try{return JSON.parse(Buffer.concat(chunks).toString('utf8'));}catch{throw new HttpError(400,'Malformed JSON');}}
const assets={'/':['index.html','text/html; charset=utf-8'],'/app.js':['app.js','text/javascript; charset=utf-8'],'/style.css':['style.css','text/css; charset=utf-8']};
export function buildServer(path='tasks.db'){
 const db=new DatabaseSync(path);db.exec("PRAGMA journal_mode=WAL; CREATE TABLE IF NOT EXISTS tasks(id TEXT PRIMARY KEY,title TEXT NOT NULL,status TEXT NOT NULL CHECK(status IN ('todo','doing','done')),created_at TEXT NOT NULL)");
 const list=db.prepare('SELECT * FROM tasks ORDER BY created_at,id'),find=db.prepare('SELECT * FROM tasks WHERE id=?'),insert=db.prepare('INSERT INTO tasks VALUES(?,?,?,?)'),update=db.prepare('UPDATE tasks SET title=?,status=? WHERE id=?'),remove=db.prepare('DELETE FROM tasks WHERE id=?');
 const server=createServer(async(req,res)=>{
  res.setHeader('X-Content-Type-Options','nosniff');res.setHeader('Content-Security-Policy',"default-src 'self'; object-src 'none'; base-uri 'none'; frame-ancestors 'none'");
  const json=(status,body)=>{res.writeHead(status,{'Content-Type':'application/json; charset=utf-8','Cache-Control':'no-store'});res.end(JSON.stringify(body));};
  try{
   const route=new URL(req.url,'http://localhost').pathname,method=req.method;
   if(method==='GET'&&Object.hasOwn(assets,route)){const [file,type]=assets[route];const bytes=await readFile(new URL('./public/'+file,import.meta.url));res.writeHead(200,{'Content-Type':type});return res.end(bytes);}
   if(route==='/api/tasks'){
    if(method==='GET')return json(200,list.all());
    if(method==='POST'){const t=validate(await readJson(req)),id=randomUUID();insert.run(id,t.title,t.status,new Date().toISOString());res.setHeader('Location','/api/tasks/'+id);return json(201,find.get(id));}
    res.setHeader('Allow','GET, POST');throw new HttpError(405,'Method not allowed');
   }
   const match=route.match(/^\/api\/tasks\/([a-f0-9-]{36})$/);
   if(match){const id=match[1];if(!find.get(id))throw new HttpError(404,'Task not found');if(method==='GET')return json(200,find.get(id));if(method==='PUT'){const t=validate(await readJson(req));update.run(t.title,t.status,id);return json(200,find.get(id));}if(method==='DELETE'){remove.run(id);res.writeHead(204);return res.end();}res.setHeader('Allow','GET, PUT, DELETE');throw new HttpError(405,'Method not allowed');}
   throw new HttpError(404,'Not found');
  }catch(err){if(!res.headersSent&&!res.destroyed)json(err instanceof HttpError?err.status:500, {error:err instanceof HttpError?err.message:'Internal server error'});}
 });server.on('close',()=>db.close());return server;
}
if(process.argv[1]&&import.meta.url===pathToFileURL(process.argv[1]).href){const port=Number(process.env.PORT||3000);buildServer(process.env.DB_PATH||'tasks.db').listen(port,'127.0.0.1',()=>console.log(`Taskboard: http://127.0.0.1:${port}`));}
