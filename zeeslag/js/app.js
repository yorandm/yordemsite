
async function setSpelerNaam($naam){
    const response = await fetch('/zeeslag/api/speler.php', 
    { 
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body:  JSON.stringify({
                naam: "Yoran"
            })
        }
    );
    const data = await response.json();
    console.log(data);
}