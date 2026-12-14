function calculerSomme(tableau) {
    let somme = 0;
    for (let i = 0; i < tableau.length; i++) {
        somme += tableau[i];
    }
    return somme;
}

function calculerMoyenne(tableau) {
    return calculerSomme(tableau) / tableau.length;
}

function trouverMaximum(tableau) {
    let maximum = tableau[0];
    for (let i = 1; i < tableau.length; i++) {
        if (tableau[i] > maximum) {
            maximum = tableau[i];
        }
    }
    return maximum;
}

let notes = [15, 12, 18, 11];
let moyenne = calculerMoyenne(notes);
let meilleure = trouverMaximum(notes);
console.log("Moyenne : " + moyenne + " | Note maximale : " + meilleure);

// Bilan personnel (à rédiger avec vos mots) :
