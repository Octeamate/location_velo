<?php

function hydrate(string $classe, array $ligne): object
    {
        $objet = new $classe();

        foreach ($ligne as $colone => $valeur) {
            $setter = 'set' . str_replace('_', '', ucwords($colone, '_'));

            if (method_exists($objet, $setter)) {
                $objet->$setter($valeur);
            }
        }
        return $objet;
    }