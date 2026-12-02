-- TrilhaTI — script de criação do banco (MySQL 8 / MariaDB 10.4+ do XAMPP)
-- Baseado no modelo de dados da Unidade 1.
-- Pode ser executado mais de uma vez: apaga e recria as tabelas.

CREATE DATABASE IF NOT EXISTS trilhati_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE trilhati_db;

DROP TABLE IF EXISTS etapa;
DROP TABLE IF EXISTS trilha;
DROP TABLE IF EXISTS certificacao;
DROP TABLE IF EXISTS usuario;

CREATE TABLE usuario (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  senha_hash VARCHAR(255) NOT NULL,
  perfil ENUM('estudante','admin') NOT NULL DEFAULT 'estudante',
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE certificacao (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nome VARCHAR(120) NOT NULL,
  emissor VARCHAR(80) NOT NULL,
  area ENUM('redes','nuvem','seguranca','dados','desenvolvimento','outra') NOT NULL,
  gratuita TINYINT(1) NOT NULL DEFAULT 0,
  custo DECIMAL(8,2) NULL,
  link_oficial VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE trilha (
  id INT PRIMARY KEY AUTO_INCREMENT,
  usuario_id INT NOT NULL,
  certificacao_id INT NULL,
  titulo VARCHAR(120) NOT NULL,
  objetivo VARCHAR(255) NULL,
  data_inicio DATE NOT NULL,
  data_meta DATE NOT NULL,
  status ENUM('ativa','pausada','concluida') NOT NULL DEFAULT 'ativa',
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_trilha_usuario FOREIGN KEY (usuario_id) REFERENCES usuario(id) ON DELETE CASCADE,
  CONSTRAINT fk_trilha_certificacao FOREIGN KEY (certificacao_id) REFERENCES certificacao(id) ON DELETE RESTRICT,
  CONSTRAINT ck_trilha_datas CHECK (data_meta > data_inicio)
) ENGINE=InnoDB;

CREATE TABLE etapa (
  id INT PRIMARY KEY AUTO_INCREMENT,
  trilha_id INT NOT NULL,
  titulo VARCHAR(150) NOT NULL,
  tipo ENUM('video','leitura','laboratorio','simulado','outro') NOT NULL,
  link VARCHAR(255) NULL,
  horas_estimadas DECIMAL(5,1) NOT NULL,
  concluida TINYINT(1) NOT NULL DEFAULT 0,
  data_conclusao DATE NULL,
  CONSTRAINT fk_etapa_trilha FOREIGN KEY (trilha_id) REFERENCES trilha(id) ON DELETE CASCADE,
  CONSTRAINT ck_etapa_horas CHECK (horas_estimadas > 0)
) ENGINE=InnoDB;
