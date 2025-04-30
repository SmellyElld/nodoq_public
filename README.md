# NODOQ 

Nodoq (eller reusrsbokning) var ett utvecklingsprojekt mellan den 10-02-2025 och 20-04-2025, Projektet var 12kp, 240 lektioner eller 180 timmar.
<br>
Systemet är gjort för att boka resurser i exempelvis lägenhetshus. Det finns möjlighet för en administrator att lägga till, uppdatera och ta bort resurser samt användare, samt boka åt en användare
<br>
**Resurser**
<br>
En resurs är det som man bokar och kan exempelvis vara bastu. Resurserna har även tidsgränser. Minimum och maximum samt intervallen man kan ändra bokningstiden.
Exempelvis om bokningsintervallen är 15 minuter, då kan man boka mellan 10:00 - 11:45, 10:01 - 10:31 men inte 10:00 - 10:31. Resurserna har även resurs färger som visas i vissa vyer.
<br>
**Användare**
<br>
En användare kan boka, avboka och ändra bokningar. De har temporära lösenord om lösenordet sätts av en administratör. Administratörer kan kolla en användares faktura, deras bokningar och boka åt användaren.
Fakturan är en sumering av en vald månads bokningars kostnader för en användare. 
<br>
**Bokningar**
<br>
Bokningar görs primärt av användare via boknings vyn men går också att skapa av administratörer. Bokningarna visas i användarens hemvy kalender samt på bokningsöversikten.
<br><br>
**Installation**
<br>
<ol>
  <li>Miljö
    <ul>
      <li>WAMP server > 3.3.7
        <ul>
          <li>PHP 8.2</li>
          <li>My SQL 8.0.3.0</li>
          <li>Apache 2.4.52.0</li>
        </ul>
      </li>
      <li>Npm 10.9.0, Node 20.18.0</li>
      <li>För att starta vue projektet beskrivs i resurs_bokning mappen</li>
      <li>Webläsare</li>
    </ul>
  </li>
  <li>settings_git.php -> settings.php
    <ul>
      <li>Databas användare - DB_USER</li>
      <li>Databas lösenord - DB_PWD</li>
      <li>Databas typ, namn och host - DSN</li>
      <li>Sätta CORS allowed origins (om vue + vite används det vara http://localhost:5173) - CORS_ALLOWED_ORIGINS</li>
      <li>Sätt jwt issuer till backendens host - JWT_ISSUER</li>
    </ul>
  </li>
  <li>index.js
    <ul>
      <li>ändra historik till frontendens path</li>
    </ul>
  </li>
  <li>Kör filen db_prod.sql i databasen</li>
  <li>Installera alla dependecies
    <ol>
      <li>cd ./resurs_bokning</li>
      <li>npm install</li>
    </ol>
  </li>
  <li>Starta Vue och Wamp
    <ol>
      <li>Hitta wamp och starta</li>
      <li>Öppna cmd</li>
      <li>cd ./resurs_bokning</li>
      <li>npm run dev</li>
    </ol>
  </li>
  <li>Logga in med epost: default@admin.com med lösenordet: Abcd1234</li>
</ol>

**v0.2 beskrivning**
### What is working?
**Admin panel:**
- List, add, edit and delete user
- List, add, edit and delete resource
- Reset user password
- create booking
- Look at invoice
- Booking oversight
- show users bookings

**User view**
- Calender for viewing own bookings
- Booking component for booking
- Booking oversight
- Invoice
- Change password

**Kiosk view**
- Login to kiosk account
- Set a resource
- view bookings for that resource

**API**
- CRUD users
- CRUD resources
- CRUD bookings
- Login, both normal accounts and kiosk accounts
- Some automatic tests 

### Things that has to be done
- **Fix JWT encryption**
- Booking logic for users, i.e. not being able to delete old bookings and booking in past time. Has to be done in both backend and frontend

### Things that would be nice
- Rules for when you can book
- SSO login

### Upphovsrätt
Vi, Eric Häggblom (smellyElld) och Waldemar Nillson (Wallram1234), erhåller alla rättigheter till detta projekt. danaconlord22 frånskriver sig alla rättigheter
