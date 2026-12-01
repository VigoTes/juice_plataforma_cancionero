public function get{{ $namePascal }}()
{
if ($this->{{ $name }} == null) return '';
return FechaHelper::formatoParaVistas($this->{{ $name }});
}

public function get{{ $namePascal }}Escrita()
{
if ($this->{{ $name }} == null) return '';
return FechaHelper::formatoFechaParaVistasEscrita($this->{{ $name }});
}
