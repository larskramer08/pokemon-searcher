function searchPokemon() {
    let name = document.getElementById("pokemonInput").value.toLowerCase().trim();
    if (name === "") {
        alert("Zoek een Pokemon!");
        return;
    }

    fetch("handelaar.php?name=" + name)
        .then(response => response.json())
        .then(data => {
            let resultDiv = document.getElementById("result");
            if (data.error) {
                resultDiv.innerHTML = `<p>${data.error}</p>`;
            } else {
                resultDiv.innerHTML = `
                    <p><strong>Naam:</strong> ${data.name}</p>
                    <p><strong>Type:</strong> ${data.type}</p>
                    <p><strong>HP:</strong> ${data.hp}</p>
                    <p><strong>Attack:</strong> ${data.attack}</p>
                    <p><strong>Defense:</strong> ${data.defense}</p>
                    <p class="source">(Uit: ${data.source})</p>
                `;
            }
        })
        .catch(error => console.error("Fout bij ophalen:", error));
}
