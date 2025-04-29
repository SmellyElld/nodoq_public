<script setup></script>
<template>
    <div class="intro-container">
        <h1>Välkommen till adminpanelen</h1>
        <p>
            På denna panel kan du lägga till, redigera och ta bort användare samt resurser.
            Du kan även kolla på bokningsläget mellan två datum för en resurs.
        </p>
        <h2>Resurser</h2>
        <p>
            För att lägga till en resurs trycker du på "Lägg till resurs", där fyller du i namnet på resursen. Ger den en beskrivning och väljer tider.
            Tiderna fungerar på detta sätt:
            <ul>
                <li>Minsta bokningsbara tid - Den tid som resursen inte går att boka mindre än</li>
                <li>Högsta bokningsbara tid - Den tid man inte kan överstiga när man bokar, notera att denna tid måste vara mera än Minsta bokningsbara tid</li>
                <li>
                    Bokningsintervall - Hur noggrann en bokning får vara. Ex: om bokningsintervallet är 15 minuter så kan man boka mellan 
                    10:00 - 11:00, 10:00 - 11:15, 10:00 - 11:45, 10:01 - 11:16 men inte 10:00 - 11:20. Det är även viktigt att notera att den <b>Högsta bokningsbara tiden måste vara delbar med bokningsintervallet</b>.
                </li>
            </ul>
            Priset som sätts på en resurs kommer att skrivas till bokningar. Det innebär att om man uppdaterar priset så kommer gamla bokningar ha kvar samma pris som när bokningen gjordes.
            Färgkoden som väljs används som ram färg för resursen och bokningar för resursen, Det kan vara en bra idé att hålla färgerna separerade från andra Resurser
        </p>
        <p>
            En redan existerande resurs går att redigera genom att trycka på resursens namn till höger. Man behöver tänka på att gamla bokningar inte påverkas av en ändring av tids inställningarna. 
            <b class="warning">Viktigt! Om en resurs tas bort, kommer alla bokningar som tillhör resursen också att tas bort!</b>
        </p>
        <h2>Användare</h2>
        <p>
            För att lägga till en användare trycker du på "Lägg till användare", där fyller du i förnamn, efternamn, e-post adress, temporärt lösenord, lägenhet och väljer en roll.
            Det Temporära lösenordet används bara en gång då användaren för första gången loggar in, då får den upp en ruta som begär om ett nytt lösenord
        </p>
        <p>
            För att redigera eller administrera en användare trycker du på deras namn till vänster. På den första raden är administrativa knappar och på den andra raden spara och ta bort. 
            När man trycker på de flesta knappar dyker en ruta upp som man kan stänga genom att trycka på krysset i högra översta hörnet eller genom att trycka utanför rutan
            <ul>
                <li>Fakturera - Visa en sammanfattning över användarens resurs bokningar för en månad. Man väljer månad genom att trycka på en och år väljer man genom att använda pilarna</li>
                <li>
                    Återställ lösenord - Här kan man återställa lösenordet, <b>Notera att detta loggar ut användaren efter 0 - 5 minuter</b>.
                    Lösenordet är temporärt, så användaren kommer behöva sätta ett nytt lösenord
                </li>
                <li>Avaktivera / aktivera - Gör att användarkontot inte går att logga in på</li>
                <li>Boka - Gör en bokning åt användaren, välj en resurs och ett datum för att boka</li>
                <li>Visa bokningar - Visa användarens bokningar för en resurs mellan två datum. Du kan även ta bort bokningar här</li>
            </ul>
            <b class="warning">Viktigt! Om en användare tas bort, kommer alla bokningar som användaren skapat också att tas bort!</b>
        </p>
    </div>


</template>
<style scoped>
    h1 {
        text-align: center;
        margin-bottom: 1rem;
    }
    h2 {
        margin-left: 0.5rem;
        margin-top: 1.5rem;
        margin-bottom: 0.4rem;
    }
    .intro-container {
        margin: auto;
        max-width: 40rem;
    }
    .warning {
        color: var(--color-warning-dark);
    }
    b {
        font-size: inherit;
        font-weight: bold;
    }
</style>