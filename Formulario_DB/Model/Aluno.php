<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class Aluno{
    protected $ra;
    protected $nome;
    protected $mae;
    protected $pai;
    protected $sexo;
    protected $nascimento;
    
    //construtor
    function __construct() {
        $this->mae = "";
        $this->nascimento = NULL;
        $this->nome = "";
        $this->pai = "";
        $this->ra = "";
        $this->sexo = "";
    }
    public function getRa() {
        return $this->ra;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getMae() {
        return $this->mae;
    }

    public function getPai() {
        return $this->pai;
    }

    public function getSexo() {
        return $this->sexo;
    }

    public function getNascimento() {
        return $this->nascimento;
    }

    public function setRa($ra) {
        $this->ra = $ra;
        return $this;
    }

    public function setNome($nome) {
        $this->nome = $nome;
        return $this;
    }

    public function setMae($mae) {
        $this->mae = $mae;
        return $this;
    }

    public function setPai($pai) {
        $this->pai = $pai;
        return $this;
    }

    public function setSexo($sexo) {
        $this->sexo = $sexo;
        return $this;
    }

    public function setNascimento($nascimento) {
        $this->nascimento = $nascimento;
        return $this;
    }


    
}

