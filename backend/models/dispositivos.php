<?php

    class Dispositivo {
        //atributos
        private $id;
        private $id_usuario;
        private $marca;
        private $modelo;
        private $nro_serieÇ;
        private $anio;
        private $tipo;
        private $foto;
        private $estado_estetico;
        private $tiempo_desuso;
        private $falla_observada;
        private $motivo_desuso;
        private $perifericos;
        private $preferencia_destino;
        private $notas;
        private $estado_proceso;

        private $db;

        //constructor
        public function __construct($conexion) {
            $this->db = $conexion;//conexion es el pdo
            $this->id_usuario = $_SESSION['id_usuario']; // Asignar el valor de id_usuario desde la sesión
        }

        //setters

        public function setMarca($marca) {
            $this->marca = $marca;
        }

        public function setModelo($modelo) {
            $this->modelo = $modelo;
        }

        public function setNro_serie($nro_serie) {
            $this->nro_serie = $nro_serie;
        }

        public function setAnio($anio) {
            $this->anio = $anio;
        }

        public function setTipo($tipo) {
            $this->tipo = $tipo;
        }

        public function setFoto($foto) {
            $this->foto = $foto;
        }

        public function setEstado_estetico($estado_estetico) {
            $this->estado_estetico = $estado_estetico;
        }

        public function setTiempo_desuso($tiempo_desuso) {
            $this->tiempo_desuso = $tiempo_desuso;
        }

        public function setFalla_observada($falla_observada) {
            $this->falla_observada = $falla_observada;
        }

        public function setMotivo_desuso($motivo_desuso) {
            $this->motivo_desuso = $motivo_desuso;
        }

        public function setPerifericos($perifericos) {
            $this->perifericos = $perifericos;
        }

        public function setPreferencia_destino($preferencia_destino) {
            $this->preferencia_destino = $preferencia_destino;
        }

        public function setNotas($notas) {
            $this->notas = $notas;
        }

        public function setEstado_proceso($estado_proceso) {
            $this->estado_proceso = $estado_proceso;
        }

        //getters

        public function getMarca() {
            return $this->marca;
        }

        public function getModelo() {
            return $this->modelo;
        }

        public function getNro_serie() {
            return $this->nro_serie;
        }

        public function getAnio() {
            return $this->anio;
        }

        public function getTipo() {
            return $this->tipo;
        }

        public function getFoto() {
            return $this->foto;
        }

        public function getEstado_estetico() {
            return $this->estado_estetico;
        }

        public function getTiempo_desuso() {
            return $this->tiempo_desuso;
        }

        public function getFalla_observada() {
            return $this->falla_observada;
        }

        public function getMotivo_desuso() {
            return $this->motivo_desuso;
        }

        public function getPerifericos() {
            return $this->perifericos;
        }

        public function getPreferencia_destino() {
            return $this->preferencia_destino;
        }

        public function getNotas() {
            return $this->notas;
        }

        public function getEstado_proceso() {
            return $this->estado_proceso;
        }

        //funcion guardar dispositivo

        public function guardarDispositivo() {
            try {
                $sql = "INSERT INTO dispositivos (id_usuario, marca, modelo, nro_serie, anio, tipo, foto, estado_estetico, tiempo_desuso, falla_observada, motivo_desuso, perifericos, preferencia_destino, notas, estado_proceso) 
                        VALUES (:id_usuario, :marca, :modelo, :nro_serie, :anio, :tipo, :foto, :estado_estetico, :tiempo_desuso, :falla_observada, :motivo_desuso, :perifericos, :preferencia_destino, :notas, :estado_proceso)";
                
                $stmt = $this->db->prepare($sql);
                return $stmt->execute([
                    ':marca'              => $this->marca,
                    ':modelo'             => $this->modelo,
                    ':nro_serie'          => $this->nro_serie,
                    ':anio'               => $this->anio,
                    ':tipo'               => $this->tipo,
                    ':foto'               => $this->foto,
                    ':estado_estetico'    => $this->estado_estetico,
                    ':tiempo_desuso'      => $this->tiempo_desuso,
                    ':falla_observada'    => $this->falla_observada,
                    ':motivo_desuso'      => $this->motivo_desuso,
                    ':perifericos'        => $this->perifericos,
                    ':preferencia_destino'=> $this->preferencia_destino,
                    ':notas'              => $this->notas,
                    ':estado_proceso'     => $this->estado_proceso
                ]);
            } catch (PDOException $e) {
                // Manejo de errores
                echo "Error al guardar el dispositivo: " . $e->getMessage();
                return false;
            }
        }
    }

?>