<?php

require_once("etudiant.php");

    class  Candidat extends Etudiant {
        private $photo_url;
        private $programme;


        public function __construct($id_etudiant, $nom, $prenom, $email, $password, $photo_url, $programme) { 
            // Constructeur pour initialiser les propriétes de la classe Etudiant.
            parent::__construct($id_etudiant, $nom, $prenom, $email, $password, null);
            $this->photo_url = $photo_url;
            $this->programme = $programme;
        }

        // Getters pour acceder aux proprietes de la classe Etudiant.

        public function getPhoto() {
            return $this->photo_url;
        }
        public function getProgramme() {
            return $this->programme;
        }

        // Setters pour modifier les proprietes de la classe Etudiant.

        public function setPhoto($photo_url) {
            $this->photo_url =$photo_url;
        }
        public function setProgramme($programme) {
            $this->programme = $programme;
        }
            
    }