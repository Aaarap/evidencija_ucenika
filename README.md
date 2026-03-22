# Evidencija Učenika

## Opis projekta
Ovaj projekat predstavlja **web aplikaciju za upravljanje kursevima i studentima** razvijenu koristeći **MVC arhitekturu** u PHP-u.  
Aplikacija omogućava **kreiranje, pregled, ažuriranje i brisanje (CRUD)** kurseva i studenata kroz jednostavno i pregledno korisničko iskustvo.  

## Tehnologije
- **PHP** – serverski jezik
- **MySQL** – baza podataka
- **HTML / CSS / JavaScript** – frontend
- **Bootstrap** – stilizacija interfejsa
- **MVC arhitektura** – organizacija koda

## Struktura projekta

config/ - konfiguracioni fajlovi (npr. konekcija na bazu)
models/ - funkcije i logika za pristup bazi (CRUD)
controllers/ - kontroleri koji obrađuju zahtjeve i pozivaju modele
views/ - HTML/PHP fajlovi za prikaz podataka
public/ - javno dostupni fajlovi (index.php, CSS, JS)

## SQL  

CREATE DATABASE php_mysql_evidencija_ucenika;
 
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    course_id INT,
    FOREIGN KEY (course_id) REFERENCES courses(id)
);
 
