
async function setSpelerNaam($naam){
    const response = await fetch('/zeeslag/api/speler.php', 
    { 
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body:  JSON.stringify({
                naam: $naam
            })
        }
    );
    const data = await response.json();
    console.log(data);
}



async function testNieuwSpel() {
    try {
        const response = await fetch('/zeeslag/api/spel.php', {
            method: 'POST'
        });

        const data = await response.json();

        if (response.ok && data.success) {
            console.log('Spel aangemaakt:', data.spelcode);
            alert('Spelcode: ' + data.spelcode);
        } else {
            console.error(response.status, data.message);
            alert(data.message);
        }
    } catch (error) {
        console.error(error);
        alert('Communicatie met de server mislukt.');
    }
}