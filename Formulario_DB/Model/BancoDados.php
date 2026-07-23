<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
class BancoDados {
    protected $ConexaoBD;
    protected $IdServidor;
    protected $NumeroUltimoErro;
    protected $DescricaoErro;
    protected $ComandoSQL;
    protected $DataSet;
    protected $NumeroRegistros;
    protected $Resultado;
    
    //Construtor
    function __construct(
            $Servidor = "") {
        $this->ConexaoBD = NULL;
        $this->NumeroUltimoErro = -1;
        $this->DescricaoErro = "";
        $this->DataSet = NULL;
        $this->NumeroRegistros = 0;
        $this->Resultado = "";
        $this->ComandoSQL = "";
        if ($Servidor === ""){ 
            $this->IdServidor = "localhost";
        }
        else {
            $this->IdServidor = $Servidor;
        }
    }
    
    // Metodos publicos
    public function AbrirConexao($user , $pass , $bd) {
        $this->ConexaoBD = new mysqli($this->IdServidor,
                                      $user,$pass,$bd);
        if (mysqli_connect_errno() != 0){
            $this->ConexaoBD = NULL;
            $this->NumeroUltimoErro = mysqli_connect_errno();
            $this->DescricaoErro = mysqli_connect_error();
            return FALSE;
        }
        else{
            $this->ConexaoBD->set_charset("utf8");
            return $this->ConexaoBD;
        }
    }
    
    public function CodigoErro(){
        return $this->NumeroUltimoErro;
    }
    
    public function MensagemErro() {
        return $this->DescricaoErro;
        
    }
    public function FecharConexao(){
        if($this->ConexaoBD == NULL){
            return FALSE;
        }
        else{
            $this->ConexaoBD->close();
            return TRUE;
        }
    }
    
    public function SetSelect($Campos = "", 
                              $Tabela = "", 
                              $CampoOrdenacao = ""){
        if(($Campos != "") && ($Tabela != "")){
            $this->ComandoSQL = "SELECT " . $Campos . 
                                 " FROM " . $Tabela ;
            
            if ($CampoOrdenacao != ""){
                $this->ComandoSQL .= " ORDER BY ";
                $this->ComandoSQL .= $CampoOrdenacao;
            }
        } 
    }
    
    public function SetCondicao($condicao = ""){
        if ($condicao != ""){
            $this->ComandoSQL .= " WHERE $condicao ";
        }
    }
    
    public function ExecSelect() {
        if ($this->ComandoSQL != ""){
            $this->DataSet = 
                    $this->ConexaoBD->query($this->ComandoSQL);
            if ($this->DataSet) {
                $this->NumeroRegistros = 
                        $this->DataSet->num_rows;
            }
            return TRUE;
        }
        else {
            return FALSE;
        }
    }
    
    public function TotalRegistros(){
        return $this->NumeroRegistros;
    }
    
    public function GetDataSet(){
        return $this->DataSet;
    }
    
    public function SetInsert($Campos = "", 
                              $Valores = "",  
                              $Tabela = ""){
        if(($Campos != "") && ($Valores != "") 
                && ($Tabela != "")){
            $this->ComandoSQL = "INSERT INTO $Tabela "
                    . "($Campos) VALUES ( $Valores )";
        }
    }
    
    public function SetUpdate($Campos = "", 
                        $Valores = "",  $Tabela = ""){
        if(($Campos != "") && ($Valores != "") 
                && ($Tabela != "") && ($Condicao != "")){
            $this->ComandoSQL = "UPDATE $Tabela SET ";
            for ($i = 0; $i < count($Campos); $i++){
                $this->ComandoSQL .= $Campos[$i] . " = " 
                        . $Valores[$i];
                if ($i < (count($Campos) - 1)){
                    $this->ComandoSQL .= ",";
                }
            }
           
            
        }
    }
    
    public function ExecComando() {
        if ($this->ComandoSQL != ""){
            $this->Resultado = $this->ConexaoBD->query($this->ComandoSQL);
            if ($this->Resultado === FALSE) {
                return FALSE;
            }
            else {
                if ($this->ConexaoBD->affected_rows == 0){
                    return FALSE;
                }
                else{
                    return TRUE;
                }                    
            }
        }
        else{
            return FALSE;
        }        
    }
    public function SetDelete( $Tabela = ""){
        if ($Tabela != ""){
            $this->ComandoSQL = "DELETE FROM $Tabela ";
        }
    }
}