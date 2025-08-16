<?php

class Escola{
    private $nomeDaEscola;
    private $endereçoEscola;
    private $diretor;
    private $alunos = array();
    private $professores = array();
    private $turmas = array();

    public function construcaoDeObjetos($nomeDosAlunos, $endereçoEscola, $diretor) {
        $this->nomeDaEscola = $nomeDaEscola;
        $this->enderecoEscola = $endereçoEscola;
        $this->diretor = $diretor;
    }

    public function adicionarAlunos($alunos) {
        $this->alunos[] = $alunos;
    }

    public function deletarAlunos($alunos) {
        if (($turmas = array_search($posicaoAluno, $this->alunos)) !== false) {
            unset($this->alunos[$posicaoAluno]);
        }
    }

    public function mostarAlunos() {
        foreach($this->alunos as $turmas) {
            echo $turmas . "\n";
        }
    }

    public function adicionarProfessores($professores) {
        $this->professores[] = $professores;
    }

    public function deletarProfessores($professores) {
        if (($turmas = array_search($posicaoProfessores, $this->professores)) !== false) {
            unset($this->professores[$posicaoProfessores]);
        }
    }

    public function mostrarProfessores() {
        foreach($this->professores as $turmas) {
            echo $turmas . "\n";
        }
    }

    public function adicionarTurmas($turmas) {
        $this->turmas[$turmas] = array();
    }

    public function adicionarAtividade($atividades, $exercicios) {
        $this->turmas[$exercicios][] = $atividades;
    }

    public function MostrarTurmas() {
        foreach ($this->turmas as $salasDeAula => $alunos) {
            echo "Turma: " . $salasDeAula . "\n";
            foreach ($salasDeAula as $alunos) {
                echo " - " . $alunos . "\n";
            }
        }
    }

    public function transicionarAlunos($posicaoAluno, $tO, $tD) {
        if (($turmas = array_search($posicaoAluno, $this->alunos[$tO])) !== false) {
            unset($this->turmas[$tO][$k]);
            $this->turmas[$tD][] = $x;
        }
    }

    public function avgG($ns) {
        return array_sum($ns) / count($ns);
    }

    public function mostrarDadosDaEscola() {
        echo "Nome: " . $this->nomeDaEscola 
        . "\nEndereço: " . $this->enderecoEscola . 
        "\nDiretor: " . $this->diretor . 
        "\nAlunos: " . count($this->alunos) . 
        "\nProfessores: " . count($this->professores) . "\n";
    }

    public function updE($e) {
        $this->e = $e;
    }

    public function getN() {
        return $this->n;
    }

    public function getD() {
        return $this->d;
    }

    public function setD($d) {
        $this->d = $d;
    }

    public function countA() {
        return count($this->a);
    }

    public function countP() {
        return count($this->p);
    }

    public function countT() {
        return count($this->t);
    }

    public function avgT($tN, $ns) {
        return array_sum($ns) / count($ns);
    }
}
