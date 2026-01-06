<?php
     class UsuarioDAO{
        public function inserir($usuario){
            try{
                $sql = "INSERT INTO usuario(email, cpf, telefone, nome, dtNascimento, endereco, senha) 
                VALUES (:email, :cpf, :telefone, :nome, :dtNascimento, :endereco, :senha)";
                $p_sql = Conexao::getInstance()->prepare($sql);
                $p_sql->bindValue(':email', $usuario->getEmail());
                $p_sql->bindValue(':cpf', $usuario->getCpf());
                $p_sql->bindValue(':telefone', $usuario->getTelefone());  
                $p_sql->bindValue(':nome', $usuario->getNome());  
                $p_sql->bindValue(':dtNascimento', $usuario->getDt());
                $p_sql->bindValue(':endereco', $usuario->getEndereco());
                $p_sql->bindValue(':senha', $usuario->getSenha());

                return $p_sql->execute();
            }catch(Exception $e){
                echo "Erro ao cadastrar Usuário: ".$e->getMessage();
            }
        }

        public function buscar($email){
            try{
                $sql = "SELECT * FROM usuario WHERE email = :email";
                $p_sql = Conexao::getInstance()->prepare($sql);
                $p_sql->bindValue(":email", "{$email}");
                $p_sql->execute();
                $lista = $p_sql->fetchAll(PDO::FETCH_ASSOC);
                return $lista;
            }catch(Exception $e){
                echo "Erro na busca do código: ".$e->getMessage();
            }
        }
        
        public function editar($usuario){
            try{
                $sql = "UPDATE usuario set cpf = :cpf, telefone = :telefone,
                nome = :nome, dtNascimento = :dt, endereco = :endereco, senha = :senha, WHERE email = :email";
                $p_sql = Conexao::getInstamce()->prepare($sql);
                $p_sql->bindValue(':cpf', $usuario->getCpf());
                $p_sql->bindValue(':telefone', $usuario->getTelefone());  
                $p_sql->bindValue(':nome', $usuario->getNome());  
                $p_sql->bindValue(':dt', $usuario->getDtNascimento());
                $p_sql->bindValue(':endereco', $usuario->getEndereco());
                $p_sql->bindValue(':senha', $usuario->getSenha());
                $p_sql->bindValue(':email', $usuario->getEmail());
            
                return $p_sql->execute();
            }catch(Exception $e){
                echo "Erro ao editar: ".$e->getMessage(); 
            }
        }
     }
?>