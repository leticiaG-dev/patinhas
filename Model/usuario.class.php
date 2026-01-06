<?php
    class Usuario{
        private $email;
        private $cpf;
        private $telefone;
        private $nome;
        private $dt;
        private $endereco;
        private $id;
        private $senha;

        public function setEmail($email){
            $this->email = $email;
        }
        public function getEmail(){
            return $this->email;
        }

        public function setNome($nome){
            $this->nome = $nome;
        } 
        public function getNome(){
            return $this->nome;
        } 


        public function setCpf($cpf){
            $this->cpf = $cpf;
        }
        public function getCpf(){
            return $this->cpf;
        }

        public function setTelefone($telefone){
            $this->telefone = $telefone;
        }
        public function getTelefone(){
            return $this->telefone;
        }

        public function setDt($dt){
            $this->dt = $dt;
        }
        public function getDt(){
            return $this->dt;
        }

        public function setEndereco($endereco){
            $this->endereco = $endereco;
        }
        public function getEndereco(){
            return $this->endereco;
        }

        public function setId($id){
            $this->id = $id;
        }
        public function getId(){
            return $this->id;
        }

        public function setSenha($senha){
            $this->senha = $senha;
        }
        public function getSenha(){
            return $this->senha;
        }

    }

?>