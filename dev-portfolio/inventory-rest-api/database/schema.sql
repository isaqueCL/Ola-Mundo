CREATE TABLE products (
 id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
 sku VARCHAR(40) NOT NULL UNIQUE,
 name VARCHAR(120) NOT NULL,
 quantity INTEGER NOT NULL CHECK (quantity >= 0),
 price_cents INTEGER NOT NULL CHECK (price_cents >= 0),
 created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
INSERT INTO products(sku,name,quantity,price_cents) VALUES
 ('NET-001','Cabo de rede CAT6',25,1500),
 ('SUP-002','Mouse USB',8,3500),
 ('NET-003','Switch de laboratório',2,22000);
