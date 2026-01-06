<?php
    class Animal{
        private $id;
        private $nome;
        private $idade;
        private $porte;
        private $especie;
        private $sexo;
        private $raca;
        private $status;
        private $descricao;
        private $endereco;
        private $foto;
        private $usuId;
        private $tipoUsu;

         public function setEndereco($id){
            $this->endereco = $id;
        }
        public function getEndereco(){
            return $this->endereco;
        }

        public function setUsuId($id){
            $this->usuId = $id;
        }
        public function getUsuId(){
            return $this->usuId;
        }

        public function setTipoUsu($tipo){
            $this->tipoUsu = $tipo;
        }
        public function getTipoUsu(){
            return $this->tipoUsu;
        }

        public function setId($id){
            $this->id = $id;
        }
        public function getId(){
            return $this->id;
        }

        public function setNome($nome){
            $this->nome = $nome;
        }
        public function getNome(){
            return $this->nome;
        }

        public function setIdade($idade){
            $this->idade = $idade;
        }
        public function getIdade(){
            return $this->idade;
        }

        public function setPorte($porte){
            $this->porte = $porte;
        }
        public function getPorte(){
            return $this->porte;
        }

        public function setEspecie($especie){
            $this->especie = $especie;
        }
        public function getEspecie(){
            return $this->especie;
        }

        public function setSexo($sexo){
            $this->sexo = $sexo;
        }
        public function getSexo(){
            return $this->sexo;
        }

        public function setRaca($raca){
            $this->raca = $raca;
        }
        public function getRaca(){
            return $this->raca;
        }

        public function setStatus($status){
            $this->status = $status;
        }
        public function getStatus(){
            return $this->status;
        }

        public function setDescricao($descricao){
            $this->descricao = $descricao;
        }
        public function getDescricao(){
            return $this->descricao;
        }

        public function setFoto($foto){
            $this->foto = $foto;
        }
        public function getFoto(){
            return $this->foto;
        }
    }
?>