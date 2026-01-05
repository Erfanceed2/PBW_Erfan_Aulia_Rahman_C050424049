/*==============================================================*/
/* DBMS name:      MySQL 5.0                                    */
/* Created on:     12/20/2025 12:18:51 PM                       */
/*==============================================================*/


drop table if exists PEMBICARA;

drop table if exists PENDAFTARAN;

drop table if exists PESERTA;

drop table if exists SEMINAR;

drop table if exists TIKET;

/*==============================================================*/
/* Table: PEMBICARA                                             */
/*==============================================================*/
create table PEMBICARA
(
   ID_PEMBICARA         int not null auto_increment,
   ID_SEMINAR           int not null,
   NAMA_PEMBICARA       varchar(100) not null,
   KEAHLIAN             varchar(100) not null,
   INSTITUSI            varchar(100) not null,
   primary key (ID_PEMBICARA)
);

alter table PEMBICARA comment 'Menyimpan data pembicara seminar';

/*==============================================================*/
/* Table: PENDAFTARAN                                           */
/*==============================================================*/
create table PENDAFTARAN
(
   ID_SEMINAR           int not null,
   ID_PESERTA           int not null,
   primary key (ID_SEMINAR, ID_PESERTA)
);

/*==============================================================*/
/* Table: PESERTA                                               */
/*==============================================================*/
create table PESERTA
(
   ID_PESERTA           int not null auto_increment,
   NAMA_PESERTA         varchar(100) not null,
   EMAIL                varchar(100) not null unique,
   NO_HP                varchar(15) not null,
   INSTANSI             varchar(100) not null,
   primary key (ID_PESERTA)
);

alter table PESERTA comment 'menyimpan data peserta';

/*==============================================================*/
/* Table: SEMINAR                                               */
/*==============================================================*/
create table SEMINAR
(
   ID_SEMINAR           int not null auto_increment,
   JUDUL_SEMINAR        varchar(150) not null,
   TEMA                 varchar(100) not null,
   TANGGAL              date not null,
   LOKASI               varchar(150) not null,
   primary key (ID_SEMINAR)
);

alter table SEMINAR comment 'Menyimpan informasi seminar';

/*==============================================================*/
/* Table: TIKET                                                 */
/*==============================================================*/
create table TIKET
(
   ID_TIKET             int not null auto_increment,
   ID_SEMINAR           int not null,
   JENIS_TIKET          varchar(50) not null,
   HARGA                decimal(10,2) not null,
   FASILITAS            text not null,
   primary key (ID_TIKET)
);

alter table TIKET comment 'Menyimpan jenis tiket seminar';

alter table PEMBICARA add constraint FK_RELATIONSHIP_3 foreign key (ID_SEMINAR)
      references SEMINAR (ID_SEMINAR) on delete cascade on update cascade;

alter table PENDAFTARAN add constraint FK_RELATIONSHIP_1 foreign key (ID_SEMINAR)
      references SEMINAR (ID_SEMINAR) on delete cascade on update cascade;

alter table PENDAFTARAN add constraint FK_RELATIONSHIP_2 foreign key (ID_PESERTA)
      references PESERTA (ID_PESERTA) on delete cascade on update cascade;

alter table TIKET add constraint FK_RELATIONSHIP_4 foreign key (ID_SEMINAR)
      references SEMINAR (ID_SEMINAR) on delete cascade on update cascade;

