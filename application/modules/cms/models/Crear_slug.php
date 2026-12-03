<?php

class Crear_slug extends CI_Model {
    function slug($string, $database = '') {
        $characters = array(
            "Á" => "A", "Ç" => "c", "É" => "e", "Í" => "i", "Ñ" => "n", "Ó" => "o", "Ú" => "u", 
            "á" => "a", "ç" => "c", "é" => "e", "í" => "i", "ñ" => "n", "ó" => "o", "ú" => "u",
            "à" => "a", "è" => "e", "ì" => "i", "ò" => "o", "ù" => "u"
        );
     
        $string = strtr($string, $characters);
        $string = strtolower(trim($string));
        $string = preg_replace("/[^a-z0-9-]/", "-", $string);
        $string = preg_replace("/-+/", "-", $string);
     
        if(substr($string, strlen($string) - 1, strlen($string)) === "-") {
            $string = substr($string, 0, strlen($string) - 1);
        }

        if($database != '') {
            // Comprobamos en bd
            $comp = $this->db->query("SELECT * FROM ".$database." WHERE slug LIKE '".$string."%' ORDER BY slug ASC");

            // Si encontro slugs similares, entonces procesamos
            if($comp->num_rows() > 0) {
                // Damos por hecho de que ya existe un slug similar. Ponemos el contador en 1
                $i = 1;
                // Vemos los resultados
                foreach($comp->result() as $key) {
                    // Si encontro un slug igual, entonces continuamos
                    if($string == $key->slug) {
                        // Optenemos el último caracter del slug
                        preg_match('/[^-]*$/', $key->slug, $results);
                        $last_word = $results[0];

                        // Si el último caracter en el slug es un número, entonces significa que se trata de un slug repetido varias veces, entonces sumamos uno más al contador
                        if(is_numeric($last_word)) {
                            $i = $i+1;
                        }
                        // Si no es un número, entonces se trata de un slug diferentem así que no lo sumamos

                        // Sumamos los slugs iguales más el nuevo que se va a agregar
                        $cuantos = $i+1;

                        // Escribimos el nuevo slug y devolvemos
                        $new_slug = $string.'-'.$cuantos;
                        $result_slug = $new_slug;
                    } else {
                         // Optenemos el último caracter del slug
                        preg_match('/[^-]*$/', $key->slug, $results);
                        $last_word = $results[0];

                        // Si el último caracter en el slug es un número, entonces significa que se trata de un slug repetido varias veces, entonces sumamos uno más al contador
                        if(is_numeric($last_word)) {
                            $i = $i+1;

                            // Comprobamos si ya existe un slug igual al que esta por aregarse
                            $this->db->where('slug', $string);
                            $exist = $this->db->get($database, 1);

                            if($exist->num_rows() > 0) {
                                // Si ya existe entonces procesamos
                                $last_word_number = (int)$last_word;
                                $next_step = $i+1;

                                // Sumamos los slugs iguales más el nuevo que se va a agregar
                                $cuantos = $i+1;

                                // Escribimos el nuevo slug y devolvemos
                                $new_slug = $string.'-'.$cuantos;
                                $result_slug = $new_slug;
                            } else {
                                // Si no existe entonces es el primero que se agregará, o el que encontró en primer lugar.
                                $result_slug = $string;
                            }
                        } else {
                            // Si no es un número, entonces se trata de un slug diferente así que no lo sumamos

                            // No encontro slugs similares, entonces es el primero que se agregará, o el que encontró en primer lugar, es uno diferente pero con una palabra similar. Así que solo devolvemos el mismo
                            $result_slug = $string;
                        }
                    }
                }
            } else {
                // No encontro slugs similares, entonces es el primero con esos caracteres, así que solo devolvemos el mismo
                $result_slug = $string;
            }

            return $result_slug;
        } else {
            return $string;
        }
    }
}

?>