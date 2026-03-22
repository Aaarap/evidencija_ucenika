<?php
class Model {
    protected $db;

    public function __construct() {
        global $config;
        if (!empty($config['db'])) {
            $this->db = $config['db'];
        }
    }
}
