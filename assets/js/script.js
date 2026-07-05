console.log("NEW SCRIPT LOADED");
alert("script.js loaded");

// Get search input element
let search = document.getElementById("search");


// Get filter dropdown element
let filter = document.getElementById("filter");



// Function to load tasks using Ajax

function loadTasks(){


    // Get current search text

    let searchValue = search.value;



    // Get selected filter

    let filterValue = filter.value;



    // Send search and filter values to search.php

    fetch(
        "search.php?q=" 
        + searchValue 
        + "&filter=" 
        + filterValue
    )


    .then(response => response.text())


    .then(data => {


        // Replace task area with filtered results

        document.getElementById("tasks").innerHTML = data;


    });


}



// Run when typing in search box

search.addEventListener(
"keyup",
loadTasks
);




// Run when selecting filter

filter.addEventListener(
"change",
loadTasks
);