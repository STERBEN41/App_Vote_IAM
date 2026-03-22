<?php

    class Vote {
        private $id_vote;
        private $id_candidat;
        private $id_etudiant;
        private $date_vote;

        public function __construct($id_vote, $id_candidat, $id_etudiant, $date_vote) {
            $this->id_vote = $id_vote;
            $this->id_candidat = $id_candidat;
            $this->id_etudiant = $id_etudiant;
            $this->date_vote = $date_vote ?? date("Y-m-d H:i:s");;

        }

        // Getters pour acceder aux proprietes de la classe Vote.

        public function getIdEtudiant() {
        return $this->id_etudiant;
        }

        public function getIdCandidat() {
            return $this->id_candidat;
        }

        public function getDateVote() {
            return $this->date_vote;
        }

        public function getId(){
            return $this->id_vote;
        }

        // Setter pour modifier les proprietes de la classe Vote.

        public function setId($id_vote) {
            return $this->id_vote = $id_vote;
        }

        public function setIdCandidat($id_candidat) {
            return $this->id_candidat = $id_candidat;
        }

        public function setIdEtudiant($id_etudiant) {
            return $this->id_etudiant = $id_etudiant;
        }

        public function setDateVote($date_vote) {
            return $this->date_vote = $date_vote;
        }
    }