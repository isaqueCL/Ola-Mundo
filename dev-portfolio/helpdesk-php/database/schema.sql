CREATE TABLE tickets (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(120) NOT NULL,
 description TEXT NOT NULL,
 priority ENUM('low','medium','high') NOT NULL DEFAULT 'medium',
 status ENUM('open','in_progress','closed') NOT NULL DEFAULT 'open',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_status (status)
);
INSERT INTO tickets (title,description,priority,status) VALUES
 ('Impressora sem comunicação','Verificar endereço IP e conectividade de rede.','high','open'),
 ('Configuração de estação','Instalar ferramentas necessárias para novo colaborador.','medium','in_progress'),
 ('Atualização de inventário','Conferência dos equipamentos de laboratório.','low','closed');
