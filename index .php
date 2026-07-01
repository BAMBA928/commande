<?php

$commandes = [
    0 => [
        'client' => 1,
        'date' => '30/09/2025',
        'montant' => 0,
        'etat' => 'PAYER',
        'product' => [
            0 => ['qte' => 5, 'productIndex' => 0],
            1 => ['qte' => 2, 'productIndex' => 1],
        ],
        'paiement' => 'reference1',
    ],

    1 => [
        'client' => 1,
        'date' => '23/12/2025',
        'montant' => 0,
        'etat' => 'IMPAYER',
        'product' => [
            0 => ['qte' => 7, 'productIndex' => 0],
            1 => ['qte' => 3, 'productIndex' => 1],
        ],
        'paiement' => null
        ,

    ]
];
$paiements = [
    0 => [
        'date' => '20/01/2026',
        'reference' => 'reference1',
        'facture' => ['date' => '20/01/2026', 'reference' => 1],
    ]
];

$products = [
    0 => ['refernce' => 'REF001', 'libelle' => 'libelle1', 'prix' => 5000, 'qte' => 50],
    1 => ['refernce' => 'REF002', 'libelle' => 'libelle2', 'prix' => 3000, 'qte' => 24],
];
$clients = [
    0 => ['nomcomplet' => 'bamba fall', 'tele' => '763640650', 'address' => 'Rufisque'],
    1 => ['nomcomplet' => 'fatou faye', 'tele' => '704045768', 'address' => 'Dakar'],
];

$productsArchived = [];

// 1 premiere 1increment produit

function saisie($message)
{
    return readline($message);
}

function requierd(string $value, array &$errors, $errormess)
{
    if (empty($value)) {
        $errors[] = $errormess;
    }
}
function unique($products, $value, array &$errors, $errormess, $key)
{
    foreach ($products as $product) {
        if ($product[$key] == $value) {
            $errors[] = $errormess;

        }


    }
}

function saveproduct(): void
{
    global $products;
    do {
        $errors = [];
        $libelle = saisie("Entez le libellé");
        requierd($libelle, $errors, "le champ est obligatoire");
        unique($products, $libelle, $errors, "ce libele existe déja", "libelle");
        foreach ($errors as $error) {
           echo "error \n";
        }

    } while (count($errors[]) !== 0);
    $products=[
        "libelle"=>$libelle
    ];


}