<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validatie-meldingen
    |--------------------------------------------------------------------------
    |
    | De standaard foutmeldingen van de validator, vertaald naar het Nederlands.
    | :attribute wordt vervangen door de naam uit 'attributes' hieronder.
    |
    */

    'accepted' => ':Attribute moet geaccepteerd worden.',
    'accepted_if' => ':Attribute moet geaccepteerd worden als :other :value is.',
    'active_url' => ':Attribute moet een geldige URL zijn.',
    'after' => ':Attribute moet een datum na :date zijn.',
    'after_or_equal' => ':Attribute moet een datum na of gelijk aan :date zijn.',
    'alpha' => ':Attribute mag alleen letters bevatten.',
    'alpha_dash' => ':Attribute mag alleen letters, cijfers, streepjes en liggende streepjes bevatten.',
    'alpha_num' => ':Attribute mag alleen letters en cijfers bevatten.',
    'any_of' => ':Attribute is ongeldig.',
    'array' => ':Attribute moet een lijst zijn.',
    'array_keys' => ':Attribute mag alleen de volgende sleutels bevatten: :values.',
    'ascii' => ':Attribute mag alleen gewone letters, cijfers en symbolen bevatten.',
    'base64' => ':Attribute moet een geldige Base64-tekst zijn.',
    'before' => ':Attribute moet een datum voor :date zijn.',
    'before_or_equal' => ':Attribute moet een datum voor of gelijk aan :date zijn.',
    'between' => [
        'array' => ':Attribute moet tussen :min en :max items bevatten.',
        'file' => ':Attribute moet tussen :min en :max kilobytes zijn.',
        'numeric' => ':Attribute moet tussen :min en :max liggen.',
        'string' => ':Attribute moet tussen :min en :max tekens lang zijn.',
    ],
    'boolean' => ':Attribute moet waar of onwaar zijn.',
    'can' => ':Attribute bevat een waarde die niet is toegestaan.',
    'confirmed' => 'De bevestiging van :attribute komt niet overeen.',
    'contains' => ':Attribute mist een verplichte waarde.',
    'current_password' => 'Het wachtwoord is onjuist.',
    'date' => ':Attribute moet een geldige datum zijn.',
    'date_equals' => ':Attribute moet een datum gelijk aan :date zijn.',
    'date_format' => ':Attribute moet het formaat :format hebben.',
    'decimal' => ':Attribute moet :decimal decimalen hebben.',
    'declined' => ':Attribute moet geweigerd worden.',
    'declined_if' => ':Attribute moet geweigerd worden als :other :value is.',
    'different' => ':Attribute en :other moeten verschillend zijn.',
    'digits' => ':Attribute moet uit :digits cijfers bestaan.',
    'digits_between' => ':Attribute moet tussen :min en :max cijfers bevatten.',
    'dimensions' => ':Attribute heeft ongeldige afmetingen.',
    'distinct' => ':Attribute heeft een dubbele waarde.',
    'doesnt_contain' => ':Attribute mag niets van het volgende bevatten: :values.',
    'doesnt_end_with' => ':Attribute mag niet eindigen met een van de volgende: :values.',
    'doesnt_start_with' => ':Attribute mag niet beginnen met een van de volgende: :values.',
    'email' => ':Attribute moet een geldig e-mailadres zijn.',
    'encoding' => ':Attribute moet gecodeerd zijn in :encoding.',
    'ends_with' => ':Attribute moet eindigen met een van de volgende: :values.',
    'enum' => ':Attribute is ongeldig.',
    'exists' => ':Attribute bestaat niet.',
    'extensions' => ':Attribute moet een van de volgende extensies hebben: :values.',
    'file' => ':Attribute moet een bestand zijn.',
    'filled' => ':Attribute moet een waarde hebben.',
    'gt' => [
        'array' => ':Attribute moet meer dan :value items bevatten.',
        'file' => ':Attribute moet groter zijn dan :value kilobytes.',
        'numeric' => ':Attribute moet groter zijn dan :value.',
        'string' => ':Attribute moet meer dan :value tekens bevatten.',
    ],
    'gte' => [
        'array' => ':Attribute moet :value items of meer bevatten.',
        'file' => ':Attribute moet groter dan of gelijk aan :value kilobytes zijn.',
        'numeric' => ':Attribute moet groter dan of gelijk aan :value zijn.',
        'string' => ':Attribute moet minimaal :value tekens bevatten.',
    ],
    'hex_color' => ':Attribute moet een geldige hexadecimale kleur zijn.',
    'image' => ':Attribute moet een afbeelding zijn.',
    'in' => ':Attribute is ongeldig.',
    'in_array' => ':Attribute moet voorkomen in :other.',
    'in_array_keys' => ':Attribute moet minstens een van de volgende sleutels bevatten: :values.',
    'integer' => ':Attribute moet een geheel getal zijn.',
    'ip' => ':Attribute moet een geldig IP-adres zijn.',
    'ipv4' => ':Attribute moet een geldig IPv4-adres zijn.',
    'ipv6' => ':Attribute moet een geldig IPv6-adres zijn.',
    'json' => ':Attribute moet geldige JSON zijn.',
    'list' => ':Attribute moet een lijst zijn.',
    'lowercase' => ':Attribute mag alleen kleine letters bevatten.',
    'lt' => [
        'array' => ':Attribute moet minder dan :value items bevatten.',
        'file' => ':Attribute moet kleiner zijn dan :value kilobytes.',
        'numeric' => ':Attribute moet kleiner zijn dan :value.',
        'string' => ':Attribute moet minder dan :value tekens bevatten.',
    ],
    'lte' => [
        'array' => ':Attribute mag niet meer dan :value items bevatten.',
        'file' => ':Attribute moet kleiner dan of gelijk aan :value kilobytes zijn.',
        'numeric' => ':Attribute moet kleiner dan of gelijk aan :value zijn.',
        'string' => ':Attribute mag maximaal :value tekens bevatten.',
    ],
    'mac_address' => ':Attribute moet een geldig MAC-adres zijn.',
    'max' => [
        'array' => ':Attribute mag niet meer dan :max items bevatten.',
        'file' => ':Attribute mag niet groter zijn dan :max kilobytes.',
        'numeric' => ':Attribute mag niet groter zijn dan :max.',
        'string' => ':Attribute mag niet meer dan :max tekens bevatten.',
    ],
    'max_digits' => ':Attribute mag niet meer dan :max cijfers bevatten.',
    'mimes' => ':Attribute moet een bestand zijn van het type: :values.',
    'mimetypes' => ':Attribute moet een bestand zijn van het type: :values.',
    'min' => [
        'array' => ':Attribute moet minimaal :min items bevatten.',
        'file' => ':Attribute moet minimaal :min kilobytes zijn.',
        'numeric' => ':Attribute moet minimaal :min zijn.',
        'string' => ':Attribute moet minimaal :min tekens bevatten.',
    ],
    'min_digits' => ':Attribute moet minimaal :min cijfers bevatten.',
    'missing' => ':Attribute mag niet aanwezig zijn.',
    'missing_if' => ':Attribute mag niet aanwezig zijn als :other :value is.',
    'missing_unless' => ':Attribute mag niet aanwezig zijn, tenzij :other :value is.',
    'missing_with' => ':Attribute mag niet aanwezig zijn als :values aanwezig is.',
    'missing_with_all' => ':Attribute mag niet aanwezig zijn als :values aanwezig zijn.',
    'multiple_of' => ':Attribute moet een veelvoud van :value zijn.',
    'not_in' => ':Attribute is ongeldig.',
    'not_regex' => 'Het formaat van :attribute is ongeldig.',
    'numeric' => ':Attribute moet een getal zijn.',
    'password' => [
        'letters' => ':Attribute moet minimaal één letter bevatten.',
        'mixed' => ':Attribute moet minimaal één hoofdletter en één kleine letter bevatten.',
        'numbers' => ':Attribute moet minimaal één cijfer bevatten.',
        'symbols' => ':Attribute moet minimaal één symbool bevatten.',
        'uncompromised' => 'Dit :attribute is uitgelekt bij een datalek. Kies een ander :attribute.',
    ],
    'present' => ':Attribute moet aanwezig zijn.',
    'present_if' => ':Attribute moet aanwezig zijn als :other :value is.',
    'present_unless' => ':Attribute moet aanwezig zijn, tenzij :other :value is.',
    'present_with' => ':Attribute moet aanwezig zijn als :values aanwezig is.',
    'present_with_all' => ':Attribute moet aanwezig zijn als :values aanwezig zijn.',
    'prohibited' => ':Attribute is niet toegestaan.',
    'prohibited_if' => ':Attribute is niet toegestaan als :other :value is.',
    'prohibited_if_accepted' => ':Attribute is niet toegestaan als :other geaccepteerd is.',
    'prohibited_if_declined' => ':Attribute is niet toegestaan als :other geweigerd is.',
    'prohibited_unless' => ':Attribute is niet toegestaan, tenzij :other in :values staat.',
    'prohibits' => ':Attribute zorgt ervoor dat :other niet aanwezig mag zijn.',
    'regex' => 'Het formaat van :attribute is ongeldig.',
    'required' => ':Attribute is verplicht.',
    'required_array_keys' => ':Attribute moet waarden bevatten voor: :values.',
    'required_if' => ':Attribute is verplicht als :other :value is.',
    'required_if_accepted' => ':Attribute is verplicht als :other geaccepteerd is.',
    'required_if_declined' => ':Attribute is verplicht als :other geweigerd is.',
    'required_unless' => ':Attribute is verplicht, tenzij :other in :values staat.',
    'required_with' => ':Attribute is verplicht als :values aanwezig is.',
    'required_with_all' => ':Attribute is verplicht als :values aanwezig zijn.',
    'required_without' => ':Attribute is verplicht als :values niet aanwezig is.',
    'required_without_all' => ':Attribute is verplicht als geen van :values aanwezig is.',
    'same' => ':Attribute en :other moeten overeenkomen.',
    'size' => [
        'array' => ':Attribute moet :size items bevatten.',
        'file' => ':Attribute moet :size kilobytes zijn.',
        'numeric' => ':Attribute moet :size zijn.',
        'string' => ':Attribute moet :size tekens lang zijn.',
    ],
    'starts_with' => ':Attribute moet beginnen met een van de volgende: :values.',
    'string' => ':Attribute moet tekst zijn.',
    'timezone' => ':Attribute moet een geldige tijdzone zijn.',
    'unique' => ':Attribute is al in gebruik.',
    'uploaded' => 'Het uploaden van :attribute is mislukt.',
    'uppercase' => ':Attribute mag alleen hoofdletters bevatten.',
    'url' => ':Attribute moet een geldige URL zijn.',
    'ulid' => ':Attribute moet een geldige ULID zijn.',
    'uuid' => ':Attribute moet een geldige UUID zijn.',

    /*
    |--------------------------------------------------------------------------
    | Eigen meldingen per veld
    |--------------------------------------------------------------------------
    */

    'custom' => [
        'items' => [
            'required' => 'Kies minimaal één gerecht.',
            'min' => 'Kies minimaal één gerecht.',
        ],
        'qr_token' => [
            'exists' => 'Deze tafel bestaat niet. Scan de QR-code opnieuw.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Leesbare veldnamen
    |--------------------------------------------------------------------------
    |
    | Zo staat er "aantal" in de melding in plaats van "items.0.quantity".
    |
    */

    'attributes' => [
        'email' => 'e-mailadres',
        'password' => 'wachtwoord',
        'qr_token' => 'tafelcode',
        'items' => 'bestelling',
        'items.*.dish_id' => 'gerecht',
        'items.*.quantity' => 'aantal',
        'items.*.note' => 'opmerking',
        'status' => 'status',
        'is_available' => 'beschikbaar',
        'session_id' => 'betaalsessie',
    ],

];
