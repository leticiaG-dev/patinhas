<?php
    class Ong{
        private $email;
        private $endereco;
        private $telefone;
        private $nome;
        private $nomeResponsavel;
        private $cpf;
        private $razaoSocial;
        private $chavePix;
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


        public function setTelefone($telefone){
            $this->telefone = $telefone;
        }
        public function getTelefone(){
            return $this->telefone;
        }

        public function setNomeResponsavel($nr){
            $this->nomeResponsavel = $nr;
        }
        public function getNomeResponsavel(){
            return $this->nomeResponsavel;
        }

        public function setCpf($cpf){
            $this->cpf = $cpf;
        }
        public function getCpf(){
            return $this->cpf;
        }

        public function setRazaoSocial($rs){
            $this->razaoSocial = $rs;
        }
        public function getRazaoSocial(){
            return $this->razaoSocial;
        }

        public function setChavePix($cp){
            $this->chavePix = $cp;
        }
        public function getChavePix(){
            return $this->chavePix;
        }

        public function setEndereco($endereco){
            $this->endereco = $endereco;
        }
        public function getEndereco(){
            return $this->endereco;
        }

        public function setId($id){
            $this->idAnimais = $id;
        }
        public function getId(){
            return $this->idAnimais;
        }

        public function setSenha($senha){
            $this->senha = $senha;
        }
        public function getSenha(){
            return $this->senha;
        }

    }
?>