create database Silksong;
use Silksong;

    create table Inseto(
        id int primary key,
        reino varchar(100),
        especie varchar(100) not null,
        moradia varchar(100) not null,
        nome varchar(100) not null, 
        armas varchar (100) not null, 
        ferramentas varchar(100),
        amuletos varchar (100),
        rosarios int,
        geo int,
        dublador varchar(100) not null
    )

ALTER TABLE Inseto MODIFY id INT NOT NULL AUTO_INCREMENT;
