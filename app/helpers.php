<?php

    function routePrefix(){
        return $subjects = [
            'v1', 'v2', 'v3','v4'
        ];
    }

    function theme(){
        return env("VERSION");
    }


?>