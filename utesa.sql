create database utesa;
use utesa;

create table estudiante(
ID_estudiante int auto_increment primary key,
nombre varchar(150) not null,
apellido varchar(150) not null,
correo varchar(100),
telefono varchar(150),
matricula varchar(50) unique

);

select ID_estudiante, nombre, apellido, correo, telefono, matricula from estudiante;