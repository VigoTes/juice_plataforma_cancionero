<?php

namespace App\UI;

use App\Debug;
use App\Departamento;

use Exception;
use Illuminate\Database\Eloquent\Model;


class FileUploader2 implements NotFillableInterface
{


  private string $file_input_name;
  private bool $isMultiple;
  private string $showedText;
  private $file_types; //array o null , "PDF","WORD"

  private int $maxSize; //on MB
  private int $randomNumber;
  private $handleChangeFunction;

  public function __construct(string $file_input_name, int $maxSize, bool $isMultiple, string $showedText, array $file_types = null, $handleChangeFunction = null)
  {
    $this->randomNumber = rand(1, 9999);

    $this->isMultiple = $isMultiple;
    $this->maxSize = $maxSize;
    $this->file_input_name = $file_input_name;
    $this->showedText = $showedText;
    $this->file_types = $file_types;
    $this->handleChangeFunction = $handleChangeFunction;
  }

  public function render()
  {
    $r = $this->randomNumber;

    $isMultiple = $this->isMultiple;
    $maxSize = $this->maxSize;
    $file_input_name = $this->file_input_name;
    $showedText = $this->showedText;
    $file_types = $this->file_types;
    $handleChangeFunction = $this->handleChangeFunction;

    return view('ComponentesUI.FileUploader2', compact('r', 'isMultiple', 'maxSize', 'file_input_name', 'showedText', 'file_types', 'handleChangeFunction'));
  }
}
