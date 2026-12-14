function calculerMoyenne(notes) {
    let somme = 0;
    for (let i = 0; i < notes.length; i++) {
        somme += notes[i];
    }
    return somme / notes.length;
}

let groupeA = [12, 14, 16];
let groupeB = [10, 18, 11, 13];
console.log("Moyenne A : " + calculerMoyenne(groupeA));
console.log("Moyenne B : " + calculerMoyenne(groupeB));

// Bilan personnel (à rédiger avec vos mots) :
