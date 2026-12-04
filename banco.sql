CREATE TABLE IF NOT EXISTS Academia (
    id INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
    Nome VARCHAR(100) NOT NULL,
    idade INT,
    peso DECIMAL(5,2),
    altura DECIMAL(3,2),
    Objetivo VARCHAR(50)
);

INSERT INTO Academia (Nome, idade, peso, altura, Objetivo) VALUES
('Ana Silva', 28, 62.50, 1.65, 'Hipertrofia'),
('Carlos Souza', 35, 88.20, 1.80, 'Emagrecimento'),
('Mariana Costa', 22, 55.00, 1.60, 'Condicionamento físico'),
('João Pereira', 41, 95.80, 1.75, 'Saúde e bem-estar');