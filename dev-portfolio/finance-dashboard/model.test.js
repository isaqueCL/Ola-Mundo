import test from 'node:test';import assert from 'node:assert/strict';import {newEntry,totals} from './model.js';
test('centavos sem erro de ponto flutuante',()=>assert.deepEqual(totals([newEntry('Salário',0.3,'income','a'),newEntry('Compra',0.1,'expense','b')]),{income:30,expense:10,balance:20}));
test('rejeita entradas inválidas',()=>{for(const a of [0,-1,NaN,Infinity,1e9])assert.throws(()=>newEntry('x',a,'income','a'));assert.throws(()=>newEntry(' ',1,'income','a'));assert.throws(()=>newEntry('x',1,'other','a'));});
