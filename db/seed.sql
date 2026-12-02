-- TrilhaTI — dados de exemplo (rode depois do schema.sql)
-- Usuários de teste:
--   administrador: admin@trilhati.com     | senha: Admin@123
--   estudante:     estudante@teste.com    | senha: Teste@123
USE trilhati_db;

INSERT INTO usuario (nome, email, senha_hash, perfil) VALUES
('Administrador', 'admin@trilhati.com', '$2y$10$yNfuZSSS7dL3g9Y2prFLj.4N0HsHhsWYemUwzXeBliwVtuOVX/oaG', 'admin'),
('Estudante Teste', 'estudante@teste.com', '$2y$10$8bonNONDKrEaCCzUkTcBVub8qkna5BpKjEEIoGxWG6CWfIfDaoGRO', 'estudante');

-- Catálogo inicial. O custo das certificações pagas fica em branco:
-- os preços mudam com frequência e o administrador preenche o valor oficial vigente.
INSERT INTO certificacao (nome, emissor, area, gratuita, custo, link_oficial) VALUES
('Introduction to Cybersecurity', 'Cisco Networking Academy', 'seguranca', 1, NULL, 'https://www.netacad.com'),
('CompTIA Security+', 'CompTIA', 'seguranca', 0, NULL, 'https://www.comptia.org/certifications/security'),
('AWS Certified Cloud Practitioner', 'Amazon Web Services', 'nuvem', 0, NULL, 'https://aws.amazon.com/certification/'),
('Microsoft Azure Fundamentals (AZ-900)', 'Microsoft', 'nuvem', 0, NULL, 'https://learn.microsoft.com/credentials/'),
('Networking Basics', 'Cisco Networking Academy', 'redes', 1, NULL, 'https://www.netacad.com'),
('Fundamentos de Linux', 'Cisco Networking Academy', 'outra', 1, NULL, 'https://www.netacad.com');

-- Trilhas de exemplo do estudante (id 2)
INSERT INTO trilha (usuario_id, certificacao_id, titulo, objetivo, data_inicio, data_meta, status) VALUES
(2, 2, 'CompTIA Security+', 'Fazer a prova antes do estágio em segurança.', '2026-10-01', '2027-03-20', 'ativa'),
(2, 1, 'Cisco Introduction to Cybersecurity', 'Concluir o curso gratuito da Cisco.', '2026-10-15', '2026-12-15', 'ativa'),
(2, 6, 'Fundamentos de Linux', 'Ganhar prática no terminal.', '2026-11-10', '2027-01-30', 'ativa');

INSERT INTO etapa (trilha_id, titulo, tipo, link, horas_estimadas, concluida, data_conclusao) VALUES
(1, 'Módulo 1 — Ameaças e vulnerabilidades', 'video', NULL, 4.0, 1, '2026-10-20'),
(1, 'Leitura — Criptografia e PKI', 'leitura', NULL, 3.0, 1, '2026-11-02'),
(1, 'Laboratório — Configurar firewall', 'laboratorio', NULL, 5.0, 0, NULL),
(1, 'Módulo 4 — Gestão de identidade e acesso', 'video', NULL, 4.0, 0, NULL),
(1, 'Simulado 1 — 90 questões', 'simulado', NULL, 2.0, 0, NULL),
(2, 'Módulo 1 — Introdução à cibersegurança', 'video', 'https://www.netacad.com', 2.0, 1, '2026-10-20'),
(2, 'Módulo 2 — Ataques, conceitos e técnicas', 'video', NULL, 3.0, 0, NULL),
(2, 'Módulo 3 — Protegendo seus dados', 'leitura', NULL, 2.0, 0, NULL),
(2, 'Questionário final', 'simulado', NULL, 1.0, 0, NULL),
(3, 'Comandos básicos do terminal', 'laboratorio', NULL, 3.0, 1, '2026-11-15'),
(3, 'Permissões de arquivos', 'leitura', NULL, 2.0, 0, NULL),
(3, 'Gerenciamento de pacotes', 'laboratorio', NULL, 2.0, 0, NULL);
