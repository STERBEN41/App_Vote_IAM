<?php 

    class Etudiant {
        private $id_etudiant; // private pour encapsuler les donnees de l'etudiant et proteger les informations sensibles.
        private $nom;
        private $prenom;
        private $email;
        private $password;
        private $status; // pour stocker le statut de l'etudiant (par exemple : "en attente", "approuve", "refuse")

        public function __construct($id_etudiant, $nom, $prenom, $email, $password, $status) { // Constructeur pour initialiser les propriétes de la classe Etudiant.
            $this->id_etudiant = $id_etudiant;
            $this->nom = $nom;
            $this->prenom = $prenom;
            $this->email = $email;
            $this->password = $password;
            $this->status = $status;
        }

        // Getters pour acceder aux proprietes de la classe Etudiant.

        public function getId() {
            return $this->id_etudiant;
        }

        public function getNom() {
            return $this->nom;
        }

        public function getPrenom() {
            return $this->prenom;
        }

        public function getEmail() {
            return $this->email;
        }

        public function getMotDePasse() {
            return $this->password;
        }
          public function getStatus() {
            return $this->status;
        }
        // Setters pour modifier les proprietes de la classe Etudiant.

        public function setId($id_etudiant) {
            $this->id_etudiant = $id_etudiant;
        }

        public function setNom($nom) {
            $this->nom =$nom;
        }

        public function setPrenom($prenom) {
            $this->prenom =$prenom;
        }

        public function setEmail($email){
            $this->email = $email;
        }

        public function setPassword($password) {
            $this->password = $password;
        }
        
        public function setStatus($status) {
            $this->status = $status;
        }
            
    }