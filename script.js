async function loadObservations(species = "") {

    let url = "get.php";

    if (species !== "") {
        url += "?species=" + encodeURIComponent(species);
    }

    const response = await fetch(url);

    if (!response.ok) {
        throw new Error("Unable to retrieve observations");
    }

    const records = await response.json();

    const table = document.getElementById("observations");

    table.replaceChildren();

    records.forEach(record => {

        const row = document.createElement("tr");

        const fields = [
            "observation_id",
            "species_name",
            "site",
            "observation_date",
            "bird_count",
            "observer"
        ];

        fields.forEach(field => {

            const cell = document.createElement("td");

            cell.textContent = record[field];

            row.appendChild(cell);
        });

        table.appendChild(row);
    });

    // Calculate overall statistics
    const summaryResponse = species === ""
        ? records
        : await fetch("get.php").then(r => {
            if (!r.ok) {
                throw new Error("Unable to retrieve summary");
            }
            return r.json();
        });

    let totalBirds = 0;

    const uniqueSpecies = new Set();

    summaryResponse.forEach(record => {
        totalBirds += Number(record.bird_count);
        uniqueSpecies.add(record.species_name);
    });

    document.getElementById("totalRecords").textContent =
        summaryResponse.length;

    document.getElementById("totalBirds").textContent =
        totalBirds;

    document.getElementById("totalSpecies").textContent =
        uniqueSpecies.size;
}


document.getElementById("observationForm")
    .addEventListener("submit", async function(event) {

    event.preventDefault();

    const data = {
        species_name: document.getElementById("species").value,
        site: document.getElementById("site").value,
        observation_date: document.getElementById("date").value,
        bird_count: Number(document.getElementById("count").value),
        observer: document.getElementById("observer").value
    };

    const message = document.getElementById("message");

    try {

        const response = await fetch("post.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (response.ok) {

            message.textContent = result.message;

            this.reset();

            document.getElementById("speciesFilter").value = "";

            await loadObservations();

        } else {

            message.textContent = result.error;
        }

    } catch (error) {

        message.textContent = error.message;
    }
});


document.getElementById("filterButton")
    .addEventListener("click", function() {

    const species = document.getElementById("speciesFilter").value;

    loadObservations(species.trim()).catch(showError);
});


document.getElementById("resetButton")
    .addEventListener("click", function() {

    document.getElementById("speciesFilter").value = "";

    loadObservations().catch(showError);
});


function showError(error) {
    document.getElementById("message").textContent =
        error.message;
}

loadObservations().catch(showError);