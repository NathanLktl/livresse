SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

CREATE SCHEMA IF NOT EXISTS `dblivresse` DEFAULT CHARACTER SET utf8;
USE `dblivresse`;

CREATE TABLE IF NOT EXISTS `Usuario` (
  `IDUsuario` INT NOT NULL AUTO_INCREMENT,
  `Nome` VARCHAR(45) NOT NULL,
  `Email` VARCHAR(45) NOT NULL,
  `Senha` VARCHAR(255) NOT NULL,
  `Telefone` VARCHAR(11),
  `Autenticacao` TINYINT(1) DEFAULT 0,
  PRIMARY KEY (`IDUsuario`),
  CONSTRAINT chk_telefone CHECK (Telefone REGEXP '^[0-9]{11}$')
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `Categoria` (
  `idCategoria` INT NOT NULL,
  `NomeCategoria` VARCHAR(45) NOT NULL,
  PRIMARY KEY (`idCategoria`)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `Livro` (
  `IDLivro` INT NOT NULL AUTO_INCREMENT,
  `Titulo` VARCHAR(45) NULL,
  `Autor` VARCHAR(45) NOT NULL,
  `AnoPubli` YEAR(4) NULL,
  `Preco` DECIMAL(10, 2) NULL,
  `StatusLivro` VARCHAR(45) NULL,
  `ImgCapa` LONGBLOB NULL,
  `DataCadastro` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `Usuario_IDUsuario` INT NOT NULL,
  `Categoria_idCategoria` INT NOT NULL,
  PRIMARY KEY (`IDLivro`, `Usuario_IDUsuario`, `Categoria_idCategoria`),
  INDEX `fk_Livro_Usuario_idx` (`Usuario_IDUsuario`),
  INDEX `fk_Livro_Categoria_idx` (`Categoria_idCategoria`),
  CONSTRAINT `fk_Livro_Usuario`
    FOREIGN KEY (`Usuario_IDUsuario`)
    REFERENCES `Usuario` (`IDUsuario`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Livro_Categoria`
    FOREIGN KEY (`Categoria_idCategoria`)
    REFERENCES `Categoria` (`idCategoria`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `Notificacao` (
  `IDNotificacao` INT NOT NULL AUTO_INCREMENT,
  `Mensagem` VARCHAR(45) NULL,
  `DataEnvio` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `Livro_IDLivro` INT NOT NULL,
  `IDUsuarioInteressado` INT NOT NULL,
  `IDDonoLivro` INT NOT NULL,
  PRIMARY KEY (`IDNotificacao`),
  INDEX `fk_Notificacao_Livro_idx` (`Livro_IDLivro`),
  INDEX `fk_Notificacao_UsuarioInteressado_idx` (`IDUsuarioInteressado`),
  INDEX `fk_Notificacao_DonoLivro_idx` (`IDDonoLivro`),
  CONSTRAINT `fk_Notificacao_Livro`
    FOREIGN KEY (`Livro_IDLivro`)
    REFERENCES `Livro` (`IDLivro`),
  CONSTRAINT `fk_Notificacao_UsuarioInteressado`
    FOREIGN KEY (`IDUsuarioInteressado`)
    REFERENCES `Usuario` (`IDUsuario`),
  CONSTRAINT `fk_Notificacao_DonoLivro`
    FOREIGN KEY (`IDDonoLivro`)
    REFERENCES `Usuario` (`IDUsuario`)
) ENGINE = InnoDB;

ALTER TABLE `Notificacao` 
ADD COLUMN `NomeInteressado` VARCHAR(100) NOT NULL,
ADD COLUMN `EmailInteressado` VARCHAR(100) NOT NULL;


CREATE TABLE IF NOT EXISTS `Compartilhamento` (
  `IDCompartilhamento` INT NOT NULL AUTO_INCREMENT,
  `Tipo` VARCHAR(45) NULL,
  `Data` DATE NULL,
  `Usuario_IDUsuario` INT NOT NULL,
  `Livro_IDLivro` INT NOT NULL,
  `Livro_Usuario_IDUsuario` INT NOT NULL,
  `Livro_Categoria_idCategoria` INT NOT NULL,
  `Avaliacao_IDAvaliacao` INT NOT NULL,
  PRIMARY KEY (`IDCompartilhamento`, `Usuario_IDUsuario`, `Livro_IDLivro`, `Livro_Usuario_IDUsuario`, `Livro_Categoria_idCategoria`, `Avaliacao_IDAvaliacao`),
  INDEX `fk_Compartilhamento_Usuario1_idx` (`Usuario_IDUsuario`),
  INDEX `fk_Compartilhamento_Livro1_idx` (`Livro_IDLivro`, `Livro_Usuario_IDUsuario`, `Livro_Categoria_idCategoria`),
  INDEX `fk_Compartilhamento_Avaliacao1_idx` (`Avaliacao_IDAvaliacao`),
  CONSTRAINT `fk_Compartilhamento_Usuario1`
    FOREIGN KEY (`Usuario_IDUsuario`)
    REFERENCES `Usuario` (`IDUsuario`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Compartilhamento_Livro1`
    FOREIGN KEY (`Livro_IDLivro`, `Livro_Usuario_IDUsuario`, `Livro_Categoria_idCategoria`)
    REFERENCES `Livro` (`IDLivro`, `Usuario_IDUsuario`, `Categoria_idCategoria`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Compartilhamento_Avaliacao1`
    FOREIGN KEY (`Avaliacao_IDAvaliacao`)
    REFERENCES `Avaliacao` (`IDAvaliacao`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `Historico` (
  `IDHistorico` INT NOT NULL AUTO_INCREMENT,
  `IDLivro` INT NULL,
  `Usuario_IDUsuario` INT NOT NULL,
  `Acao` VARCHAR(255) NOT NULL,
  `Detalhes` TEXT NULL,
  `DataHora` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IDHistorico`),
  FOREIGN KEY (`IDLivro`) REFERENCES `Livro`(`IDLivro`)
    ON DELETE SET NULL
    ON UPDATE CASCADE,
  FOREIGN KEY (`Usuario_IDUsuario`) REFERENCES `Usuario`(`IDUsuario`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE = InnoDB;

INSERT INTO Categoria (idCategoria, NomeCategoria) VALUES 
(1, 'Ficção'), 
(2, 'Não-ficção'), 
(3, 'Material Acadêmico');

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
