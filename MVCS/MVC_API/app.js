const btnDatas = document.querySelector("#btnDatas");
const container = document.querySelector(".container");
let characters = [];

function create() {
  characters.forEach((character) => {
    const name = document.createElement("p");
    name.textContent = character.name + " du coté " + character.side;
    container.appendChild(name);
  });
}

function getAppData() {
  fetch("http://localhost/Compagnon_de_Code/MVC/api_characters")
    .then((response) => {
      if (!response.ok) {
        throw new Error("Probleme de connexion");
      }
      return response.json();
    })
    .then((data) => {
      //   console.log(data);
      characters = data;
      console.log(characters);
      create();
    })
    .catch((error) => {
      console.error("Probleme de récupération des données !");
    });
}

btnDatas.addEventListener("click", getAppData);

let tarifs = [
  { id: 1, ville: "paris", tarifs: 20 },
  { id: 2, ville: "berlin", tarifs: 30 },
  { id: 3, ville: "londres", tarifs: 22 },
];
