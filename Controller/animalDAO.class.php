<?php
    class AnimalDAO{
        public function inserir($animal){
            try{
                $sql = "INSERT INTO animal(nome, idade, porte, especie, endereco, sexo, raca, status, descricao, foto) 
                VALUES (:nome, :idade, :porte, :especie, :endereco, :sexo, :raca, :status, :descricao, :foto)";
                $p_sql = Conexao::getInstamce()->prepare($sql);
                $p_sql->bindValue(':nome', $animal->getNome());
                $p_sql->bindValue(':idade', $animal->getIdade());
                $p_sql->bindValue(':especie', $animal->getEspecie());
                $p_sql->bindValue(':porte', $animal->getPorte());
                $p_sql->bindValue(':endereco', $animal->getEndereco());
                $p_sql->bindValue(':sexo', $animal->getSexo());
                $p_sql->bindValue(':raca', $animal->getRaca());
                $p_sql->bindValue(':status', $animal->getStatus());
                $p_sql->bindValue(':descricao', $animal->getDescricao());
                $p_sql->bindValue(':foto', $animal->getFoto());
                return $p_sql->execute();
            }catch(Exception $e){
                echo "Erro ao cadastrar animal: ".$e->getMessage();
            }
        }

        public function buscar($codigo){
            try{
                $sql = "SELECT * FROM animal";
                $p_sql = Conexao::getInstance()->prepare($sql);
                $p_sql->execute();
                $lista = $p_sql->fetchAll(PDO::FETCH_ASSOC);
                
                return $lista;
            }catch(Exception $e){
                echo "Erro na busca do código: ".$e->getMessage();
            }
        }
        
        public function editar($animal){
            try{
                $sql = "UPDATE animal set nome = :nome, idade = :idade, porte = :porte, especie = :especie, endereco = :endereco, sexo = :sexo,
                 raca = :raca, status = :status, descricao = :descricao, foto = :foto WHERE idAdoacao = :id";
                $p_sql = Conexao::getInstamce()->prepare($sql);
                $p_sql->bindValue(':nome', $animal->getNome());
                $p_sql->bindValue(':idade', $animal->getIdade());
                $p_sql->bindValue(':especie', $animal->getEspecie());
                $p_sql->bindValue(':porte', $animal->getPorte());
                $p_sql->bindValue(':endereco', $animal->getEndereco());
                $p_sql->bindValue(':sexo', $animal->getSexo());
                $p_sql->bindValue(':raca', $animal->getRaca());
                $p_sql->bindValue(':status', $animal->getStatus());
                $p_sql->bindValue(':descricao', $animal->getDescricao());
                $p_sql->bindValue(':foto', $animal->getFoto());
                $p_sql->bindValue(':id', $animal->getId());
            
                return $p_sql->execute();
            }catch(Exception $e){
                echo "Erro ao editar: ".$e->getMessage(); 
            }
        }

        public function deletar($id){
            try{
                $sql = "DELETE FROM animal WHERE idAdocao = :id";
                $p_sql = Conexao::getInstance()->prepare($sql);
                $p_sql->bindValue(':id', "{$id}");

                return $p_sql->execute();
            }catch(Exception $e){
                echo "Erro ao deletar animal: ".$e->getMessage();
            }
        }
    }

?>