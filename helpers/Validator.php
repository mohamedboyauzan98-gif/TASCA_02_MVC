<?php

/**
 * Validació de dades: formularis i paràmetres de la ruta.
 */
class Validator
{
    /**
     * Valida el nom d'una tasca: obligatori (després de trim) i màxim 255 caràcters.
     * Retorna ['valid' => bool, 'message' => string] o ['valid' => true, 'value' => string].
     */
    public static function validateName(string $nom): array
    {
        $nom = trim($nom);

        if ($nom === '') {
            return ['valid' => false, 'message' => 'El nom de la tasca és obligatori.'];
        }

        if (mb_strlen($nom) > 255) {
            return ['valid' => false, 'message' => 'El nom no pot superar els 255 caràcters.'];
        }

        return ['valid' => true, 'value' => $nom];
    }

    /**
     * Valida l'identificador: ha de ser un enter positiu.
     */
    public static function validateId(string $id): bool
    {
        return ctype_digit($id) && (int)$id > 0;
    }
}
