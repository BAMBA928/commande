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
    0 => ['reference' => 'REF001', 'libelle' => 'libelle1', 'prix' => 5000, 'qte' => 50],
    1 => ['reference' => 'REF002', 'libelle' => 'libelle2', 'prix' => 3000, 'qte' => 24],
];
$clients = [
    0 => ['nomcomplet' => 'bamba fall', 'tele' => '763640650', 'adresse' => 'Rufisque'],
    1 => ['nomcomplet' => 'fatou faye', 'tele' => '704045768', 'adresse' => 'Dakar'],
];

$tabAchiver = [];

// 1 premiere 1increment produit

function saisie(string $message)
{
    return readline($message);
}
function afficheErrors(array $errors)
{
    foreach ($errors as $errorField) {
        foreach ($errorField as $error)
            echo "$error \n";
    }

}
function requierd(string $value, array &$errors, string $errormess,string $fieledName = "libelle"):void
{
    if (empty($value)) {
        $errors[$fieledName]["requierd"] = $errormess;
    }
}
function unique(array $products, string $value, array &$errors, string $errormess, string $key):void
{
    foreach ($products as $product) {
        if ($product[$key] == $value) {
            $errors[$key]['unique'] = $errormess;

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
        $prix = saisie("Entez le prix");
        $qte = saisie("Entez le quantite");
        afficheErrors($errors);
    } while (count($errors) != 0);
    $product = [
        "libelle" => $libelle,
        "reference" => genererReference($products),
        "prix" => $prix,
        "qte" => $qte,
    ];
    $products[] = $product;

}
function genererReference(array $products)
{
    $taille = (count($products) + 1);
    if ($taille <= 9) {
        $reference = "REF00";

    } elseif ($taille <= 99) {
        $refrence = "REF0";
    } else {
        $reference = "REF";
    }
    return $reference . $taille;
}
function suprimeproduct(array &$tableaux, int $index): array
{
    return array_splice($tableaux, $index, 1)[0];
}
function recupereProduit(string $valeur, array $products): int
{
    foreach ($products as $index => $product) {
        if ($product["libelle"] == $valeur) {
            return $index;
        }

    }
    return -1;
}

function afficherAchiver(array $tableaux): void
{
    foreach ($tableaux as $tableau) {
        echo "{$tableau['libelle']}" . "\n";
    }
}

function archiver(): void
{
    global $tabAchiver, $products;

    $valeur = saisie("Entrer le liblellé");
    $indexprod = recupereProduit($valeur, $products);
    if ($indexprod !== -1) {
        $tabAchiver[] = suprimeproduct($products, $indexprod);
       
    } else {
        echo "Ce produit n'existe pas!!";
    }


}
saveproduct();
archiver();
afficherAchiver($tabAchiver);
// increment 2 pour les clients
function saveClient()
{
    global $clients;
    do {
        $errors = [];
        $nom = saisie("Entrer votre nom:");
        requierd($nom, $errors, "Le nom est obligatoire", "nom");
        $telephone = saisie("Entrer le telephone: ");
        requierd($telephone, $errors, "Le telephone est obligatoire", "tele");
        unique($clients, $telephone, $errors, "Le telephone exist deja", "tele");
        $adress = saisie("Entrer votre adresse");
        afficheErrors($errors);
    } while (count($errors) != 0);

    $Client = [
        'nomcomplet' => $nom,
        'tele' => $telephone,
        'adresse' => $adress
    ];

    $clients[] = $Client;

}

saveClient();

function clientsSansCommande(array $clients, array $commandes): void
{
    foreach ($clients as $indexClient => $client) {

        $aUneCommande = false;
        foreach ($commandes as $commande) {
                if ($commande["client"] == $indexClient ) {

                $aUneCommande = true;
                    
                }
           
            }

        if (!$aUneCommande) {

            echo $client["nomcomplet"] . PHP_EOL;

        }
    }
}
clientsSansCommande($clients,$commandes);