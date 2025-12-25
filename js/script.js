// Validation Logic [cite: 24-27]
function validateForm() {
    let name = document.getElementById("name").value;
    let age = document.getElementById("age").value;

    // Name: Alphabets only
    let nameRegex = /^[a-zA-Z\s]+$/;
    if (!nameRegex.test(name)) {
        document.getElementById("nameError").innerHTML = "<i class='fa-solid fa-circle-exclamation'></i> Name must contain only letters.";
        return false;
    } else {
        document.getElementById("nameError").innerHTML = "";
    }

    // Age: 1-120
    if (age < 1 || age > 120) {
        document.getElementById("ageError").innerHTML = "<i class='fa-solid fa-circle-exclamation'></i> Age must be between 1 and 120.";
        return false;
    } else {
        document.getElementById("ageError").innerHTML = "";
    }
    return true;
}

// Live Search Function (Productivity Feature)
function searchTable() {
    let input = document.getElementById("searchInput");
    let filter = input.value.toUpperCase();
    let table = document.getElementById("patientTable");
    let tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) { // Start at 1 to skip header
        let tdName = tr[i].getElementsByTagName("td")[1];
        let tdEmail = tr[i].getElementsByTagName("td")[2];

        if (tdName || tdEmail) {
            let txtValueName = tdName.textContent || tdName.innerText;
            let txtValueEmail = tdEmail.textContent || tdEmail.innerText;

            if (txtValueName.toUpperCase().indexOf(filter) > -1 || txtValueEmail.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}