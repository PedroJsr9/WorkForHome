document.addEventListener("DOMContentLoaded", () => {

loadResults();

document
.getElementById("pollForm")
.addEventListener("submit", vote);

});

function vote(e){

e.preventDefault();

const selected =
document.querySelector(
'input[name="option"]:checked'
);

if(!selected){

alert("Please select an option.");

return;
}

fetch("api/vote.php",{

method:"POST",

headers:{
"Content-Type":
"application/json"
},

body: JSON.stringify({
option:selected.value
})

})

.then(response=>response.json())
.then(data=>{

document
.getElementById("message")
.classList.remove("d-none");

document
.getElementById("message")
.innerText="Vote submitted!";

renderResults(data.options);

});

}

function loadResults(){

fetch("api/getResults.php")

.then(response=>response.json())

.then(data=>{

renderResults(data.options);

});

}

function renderResults(options){

let html="";

let totalVotes =
options.reduce(
(sum,item)=>
sum+item.votes,0
);

options.forEach(item=>{

const percentage =
totalVotes === 0
? 0
: ((item.votes/totalVotes)*100).toFixed(1);

html += `

<p>${item.name}
(${item.votes})
</p>

<div class="progress">

<div
class="progress-bar bg-success"
style="width:${percentage}%">

${percentage}%

</div>

</div>

`;

});

document
.getElementById("results")
.innerHTML=html;

}