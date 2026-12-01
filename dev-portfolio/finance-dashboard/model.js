export function newEntry(title, amount, type, id) {
  const cents = Math.round(Number(amount) * 100);
  if (typeof title !== 'string' || !title.trim() || title.trim().length > 100 || !Number.isSafeInteger(cents) || cents < 1 || cents > 100000000 || !['income','expense'].includes(type)) throw new Error('Informe uma descrição e um valor válido.');
  return {id, title: title.trim(), cents, type};
}
export function totals(entries) {
  const income = entries.filter(x=>x.type==='income').reduce((s,x)=>s+x.cents,0);
  const expense = entries.filter(x=>x.type==='expense').reduce((s,x)=>s+x.cents,0);
  return {income,expense,balance:income-expense};
}
