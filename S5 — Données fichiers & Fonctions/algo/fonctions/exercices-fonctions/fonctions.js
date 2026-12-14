function calculerSurface(longueur, largeur) {
    return longueur * largeur;
}

function estGrand(surface) {
    return surface >= 100;
}

let surfacePiece = calculerSurface(12, 10);
let grande = estGrand(surfacePiece);
console.log("Surface : " + surfacePiece + " m²");
console.log("Grande pièce : " + grande);

// Bilan personnel (à rédiger avec vos mots) :
