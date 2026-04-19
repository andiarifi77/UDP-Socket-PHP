# UDP-Socket-PHP
- Sistem klient-server me UDP

- Përshkrimi i Projektit

Ky projekt implementon një sistem komunikimi klient-server duke përdorur protokollin UDP dhe gjuhën programuese PHP. Serveri dëgjon (listens) kërkesat hyrëse nga disa klientë dhe i proceson ato në formë komandash si operacione me file dhe ekzekutim komandash në sistem.

Ky aplikacion demonstron konceptet bazë të rrjeteve kompjuterike si programimi me socket-e, komunikimi UDP dhe ndërveprimi me shumë klientë njëkohësisht.


- Teknologjitë e përdorura

1. PHP (CLI - Command Line Interface)
2. UDP Sockets
3. XAMPP (for PHP)


- Arkitektura e Sistemit

a. Serveri:
1. Dëgjon në portin `5000`
2. Menaxhon disa klientë njëkohësisht
3. Proceson komandat e pranuara
4. Menaxhon operacionet me file në sistem

b. Klienti:
1. Dërgon komanda tek serveri
2. Pranon dhe shfaq përgjigjet nga serveri


- Funksionalitetet

1. Komunikim përmes UDP
2. Mbështetje për shumë klientë
3. Listimi i file-ve (`list`)
4. Leximi i file-ve (`read filename`)
5. Shkrimi në file (`write filename content`) – vetëm për admin
6. Ekzekutim i komandave në sistem (`execute command`) – vetëm për admin
7. Test i lidhjes (`ping`)
8. Menaxhim i timeout

- Siguria

Komandat me privilegje të larta (admin-only) janë të kufizuara vetëm për përdorues të autorizuar.

Funksionet e kufizuara përfshijnë:
1. Shkrim në file
2. Ekzekutim të komandave të sistemit

Përdorimi i komandave të sistemit është i rrezikshëm dhe duhet trajtuar me kujdes.

- Vërejtje

Ky projekt përdor UDP, që do të thotë:

1. Nuk garanton dërgim të mesazhit (no delivery guarantee)
2. Nuk ka lidhje të qëndrueshme midis klientit dhe serverit
3. Çdo mesazh trajtohet në mënyrë të pavarur


- Rezultatet e të nxënit

1. Kuptimi i dallimit midis UDP dhe TCP
2. Programimi me socket-e në PHP
3. Arkitektura klient-server
4. Koncepte bazë të sigurisë në rrjete


 Autori

Projekt studentor (grupi 6) – Rrjeta Kompjuterike