<?php

namespace Rotaz\GeoData\Form\Components;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Validation\ValidationException;
use Rotaz\GeoData\Facades\GeoDataFacade;
use Livewire\Component as Livewire;
use Filament\Actions\Action;

class CepInput extends TextInput
{
    private string $mode = 'suffix';

    private string $errorMessage = 'CEP inválido.';

    private string $actionLabel = 'Buscar CEP';

    private bool $actionLabelHidden = false;

    private string $logradouroField = 'logradouro';

    private string $bairroField = 'bairro';

    private string $municipioField = 'municipio';

    private string $ufField = 'uf';

    private string $numeroField = 'numero';

    private String  $complementoField = 'complemento';

    private bool $setAllFields = true;

    public function setMode(string $mode): static
    {
        $this->mode = $mode;

        return $this;
    }
    public function setErrorMessage(string $errorMessage): static
    {
        $this->errorMessage = $errorMessage;

        return $this;
    }

    public function setActionLabel(string $actionLabel): static
    {
        $this->actionLabel = $actionLabel;

        return $this;
    }

    public function setActionLabelHidden(bool $actionLabelHidden): static
    {
        $this->actionLabelHidden = $actionLabelHidden;

        return $this;
    }

    public function setLogradouroField(string $logradouroField): static
    {
        $this->logradouroField = $logradouroField;

        return $this;
    }

    public function setBairroField(string $bairroField): static
    {
        $this->bairroField = $bairroField;

        return $this;
    }

    public function setMunicipioField(string $municipioField): static
    {
        $this->municipioField = $municipioField;

        return $this;
    }

    public function setUfField(string $ufField): static
    {
        $this->ufField = $ufField;

        return $this;
    }

    public function setNumeroField(string $numeroField): static
    {
        $this->numeroField = $numeroField;

        return $this;
    }

    public function setComplementoField(string $complementoField): static
    {
        $this->complementoField = $complementoField;

        return $this;
    }

    public function setSetAllFields(bool $setAllFields): static
    {
        $this->setAllFields = $setAllFields;

        return $this;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('CEP')
            ->placeholder('00000-000')
            ->mask('99999-999')
            ->extraAttributes(['autocomplete' => 'off']);
        $this->suffixAction(function () {
            if ($this->mode === 'suffix') {
                return Action::make('search-action-'.$this->getKey())
                    ->label($this->actionLabel)
                    ->hiddenLabel($this->actionLabelHidden)
                    ->icon('heroicon-o-magnifying-glass')
                    ->action(function ($state, Livewire $livewire, Set $set, Component $component) {
                        $this->findByCep($state, $livewire, $set, $component);
                    })
                    ->cancelParentActions();
            }

            return null;
        });
        $this->prefixAction(function () {
            if ($this->mode === 'prefix') {
                return Action::make('search-action-'.$this->getKey())
                    ->label($this->actionLabel)
                    ->hiddenLabel($this->actionLabelHidden)
                    ->icon('heroicon-o-magnifying-glass')
                    ->action(function ($state, Livewire $livewire, Set $set, Component $component) {
                        $this->lookup($state, $livewire, $set, $component);
                    })
                    ->cancelParentActions();
            }

            return null;
        });
    }

    /**
     * @throws ValidationException
     */
    protected function lookup($state, Livewire $livewire, Set $set, Component $component): void
    {
        $livewire->validateOnly($component->getKey());
        $cepData = GeoDataFacade::searchByCep($state);
        if (empty($cepData) || empty($cepData['cep'])) {
            throw ValidationException::withMessages([
                $component->getKey() => $this->errorMessage,
            ]);
        }
        $set($this->logradouroField, data_get($cepData,'logradouro'));
        $set($this->bairroField, data_get($cepData,'bairro'));
        $set($this->municipioField, data_get($cepData,'municipio'));
        $set($this->ufField, data_get($cepData,'uf'));
        if ($this->setAllFields) {
            $set($this->numeroField, null);
            $set($this->complementoField, null);
        }

    }

}
