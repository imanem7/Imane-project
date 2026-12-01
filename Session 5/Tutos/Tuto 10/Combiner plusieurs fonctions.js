function calculerTotal(tableau) {
    let somme = 0;
    for (let i = 0 ; i < tableau.length ; i++) {
        somme += tableau[i];
    }

    return somme;
}

function calculerMoyenne(tableau) {
    let somme = calculerTotal(tableau);

    return somme / tableau.length;
}

function trouverMeilleureVente(tableau) {
    let max = tableau[0];
    for ( let i = 1 ; i < tableau.length ; i++) {
        if (max < tableau [i])
        max = tableau[i];
    }
    return max;
}

function trouverPlusPetiteVente(tableau) {
    let min = tableau[0];
    for ( let i = 1 ; i < tableau.length ; i++) {
        if (min > tableau [i])
        min = tableau[i];
    }
    return min;
}

let ventes = [250, 400, 150, 600, 350, 200, 500];

let totalVentes = calculerTotal(ventes);
let moyenneVentes = calculerMoyenne(ventes);
let meilleureVente = trouverMeilleureVente(ventes);
let plusPetiteVente = trouverPlusPetiteVente(ventes);

console.log ("Le total des ventes est : " + totalVentes +" DH");
console.log ("La moyenne des ventes est : " + moyenneVentes +" DH");
console.log ("La meilleur vente est : " + meilleureVente +" DH");
console.log ("La plus petite vente est : " + plusPetiteVente +" DH");