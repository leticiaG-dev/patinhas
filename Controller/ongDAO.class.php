
<?php
     class OngDAO{
        public function inserir($ong){
            try{
                $sql = "INSERT INTO ong(email, telefone, nome, endereco, nomeResponsavel, cpf, razaoSocial, senha) 
                VALUES (:email, :telefone, :nome, :endereco, :nomeResponsavel, :cpf,:razaoSocial, :senha)";
                $p_sql = Conexao::getInstance()->prepare($sql);
                $p_sql->bindValue(':email', $ong->getEmail());
                $p_sql->bindValue(':telefone', $ong->getTelefone());  
                $p_sql->bindValue(':nome', $ong->getNome());  
                $p_sql->bindValue(':endereco', $ong->getEndereco());
                $p_sql->bindValue(':nomeResponsavel', $ong->getNomeResponsavel());
                $p_sql->bindValue(':cpf', $ong->getCpf());
                $p_sql->bindValue(':razaoSocial', $ong->getRazaoSocial());
                $p_sql->bindValue(':senha', $ong->getSenha());

                return $p_sql->execute();
            }catch(Exception $e){
                echo "Erro ao cadastrar animal: ".$e->getMessage();
            }
        }

        public function buscar($email){
            try{
                $sql = "SELECT * FROM ong WHERE email = :email";
                $p_sql = Conexao::getInstance()->prepare($sql);
                $p_sql->bindValue(":email", "{$email}");
                $p_sql->execute();
                $lista = $p_sql->fetchAll(PDO::FETCH_ASSOC);
                
                return $lista;
            }catch(Exception $e){
                echo "Erro na busca do código: ".$e->getMessage();
            }
        }
        
        public function editar($ong){
            try{
                $sql = "UPDATE ong set telefone = :telefone,
                nome = :nome, endereco = :endereco, nomeResponsavel = :nomeResponsavel, cpf = :cpf, razaoSocial = :razaoSocial, senha = :senha, chavePix = :chave WHERE email = :email";
                $p_sql = Conexao::getInstance()->prepare($sql);
                $p_sql->bindValue(':email', $ong->getEmail());
                $p_sql->bindValue(':cmpj', $ong->getCnpj());
                $p_sql->bindValue(':telefone', $ong->getTelefone());  
                $p_sql->bindValue(':nome', $ong->getNome());  
                $p_sql->bindValue(':endereco', $ong->getEndereco());
                $p_sql->bindValue(':nomeResponsavel', $ong->getNomeResponsavel());
                $p_sql->bindValue(':cpf', $ong->getCpf());
                $p_sql->bindValue(':razaoSocial', $ong->getRazaoSocial());
                $p_sql->bindValue(':senha', $ong->getSenha());
                $p_sql->bindValue(':chave', $ong->getChavePix());
            
                return $p_sql->execute();
            }catch(Exception $e){
                echo "Erro ao editar: ".$e->getMessage(); 
            }
        }
     }
?>