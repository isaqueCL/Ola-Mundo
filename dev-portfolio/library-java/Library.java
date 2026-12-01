import java.io.*;
import java.nio.charset.StandardCharsets;
import java.nio.file.*;
import java.util.*;

public class Library {
    record Book(UUID id, String title, String author, boolean loaned) {}
    private final Path path;
    private final Map<UUID,Book> books = new LinkedHashMap<>();
    Library(Path path) throws IOException {
        this.path=path.toAbsolutePath();
        if (Files.exists(this.path)) for(String line:Files.readAllLines(this.path,StandardCharsets.UTF_8)) {
            String[] f=line.split("\t",-1);
            if(f.length!=4 || !(f[3].equals("true") || f[3].equals("false")))throw new IOException("Invalid database row");
            UUID id=UUID.fromString(f[0]);books.put(id,new Book(id,decode(f[1]),decode(f[2]),Boolean.parseBoolean(f[3])));
        }
    }
    private static String encode(String s){return Base64.getEncoder().encodeToString(s.getBytes(StandardCharsets.UTF_8));}
    private static String decode(String s){return new String(Base64.getDecoder().decode(s),StandardCharsets.UTF_8);}
    private void persist() throws IOException {
        Files.createDirectories(path.getParent());Path temp=Files.createTempFile(path.getParent(),"library-",".tmp");
        try {List<String> rows=new ArrayList<>();for(Book b:books.values())rows.add(b.id()+"\t"+encode(b.title())+"\t"+encode(b.author())+"\t"+b.loaned());Files.write(temp,rows,StandardCharsets.UTF_8);try{Files.move(temp,path,StandardCopyOption.REPLACE_EXISTING,StandardCopyOption.ATOMIC_MOVE);}catch(AtomicMoveNotSupportedException e){Files.move(temp,path,StandardCopyOption.REPLACE_EXISTING);}}finally{Files.deleteIfExists(temp);}
    }
    Book add(String title,String author) throws IOException {if(title.isBlank()||author.isBlank())throw new IllegalArgumentException("Title and author required");Book b=new Book(UUID.randomUUID(),title.strip(),author.strip(),false);books.put(b.id(),b);try{persist();}catch(IOException e){books.remove(b.id());throw e;}return b;}
    List<Book> list(){return List.copyOf(books.values());}
    void loan(UUID id,boolean state) throws IOException {Book b=books.get(id);if(b==null)throw new IllegalArgumentException("Book not found");if(b.loaned()==state)throw new IllegalStateException("Book already in requested state");books.put(id,new Book(id,b.title(),b.author(),state));try{persist();}catch(IOException e){books.put(id,b);throw e;}}
    public static void main(String[] args){try{Library lib=new Library(Path.of(System.getenv().getOrDefault("LIBRARY_DB","books.tsv")));if(args.length==0)throw new IllegalArgumentException("Usage: java Library add TITLE AUTHOR | list | borrow ID | return ID");switch(args[0]){case "add"->{if(args.length!=3)throw new IllegalArgumentException("Provide title and author");System.out.println(lib.add(args[1],args[2]));}case "list"->{if(args.length!=1)throw new IllegalArgumentException("No arguments expected");lib.list().forEach(System.out::println);}case "borrow","return"->{if(args.length!=2)throw new IllegalArgumentException("Provide book UUID");lib.loan(UUID.fromString(args[1]),args[0].equals("borrow"));System.out.println("Updated");}default->throw new IllegalArgumentException("Unknown command");}}catch(Exception e){System.err.println(e.getMessage());System.exit(1);}}
}
