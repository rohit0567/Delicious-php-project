
function searchFood(){

let input = document.getElementById("searchInput").value.toLowerCase();

let items = document.getElementsByClassName("menu-item");

for(let i=0;i<items.length;i++){

let text = items[i].innerText.toLowerCase();

if(text.includes(input)){
items[i].style.display="block";
}
else{
items[i].style.display="none";
}

}

}
