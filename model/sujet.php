<?php
class Sujet
{
    private $id = null;
    private $nom = null;
    private $description = null;

    public function __construct($nom, $description)
    {
        $this->nom = $nom;
        $this->description = $description;
    }

    // ID
    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    // Nom
    public function getNom()
    {
        return $this->nom;
    }

    public function setNom($nom)
    {
        $this->nom = $nom;
    }

    // Description
    public function getDescription()
    {
        return $this->description;
    }

    public function setDescription($description)
    {
        $this->description = $description;
    }
}
