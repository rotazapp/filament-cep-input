<div class="filament-hidden">

![Filament CEP Input](https://raw.githubusercontent.com/rotazapp/filament-cep-input/art/rotazapp-filament-cep-field.png)

</div>

# Filament CEP Input

[![Latest Version on Packagist](https://img.shields.io/packagist/v/rotazapp/filament-cep-input.svg?style=flat-square)](https://packagist.org/packages/rotazapp/filament-cep-input)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/rotazapp/filament-cep-input/fix-php-code-style-issues.yml?branch=main&label=code%20style&style=flat-square)]( )
[![Total Downloads](https://img.shields.io/packagist/dt/rotazapp/filament-cep-input.svg?style=flat-square)](https://packagist.org/packages/rotazapp/filament-cep-input)

The Filament CEP Input is a custom input component designed specifically for Brazilian postal codes (CEP - Código de Endereçamento Postal). This component extends Filament's form capabilities by providing a specialized input field that handles CEP formatting, validation, and automatic address lookup.
In 1971, the Brazilian Post and Telegraph Company created the CEP system to facilitate the organization of addresses in Brazil, with a 5-digit CEP structure.

In 1992, with the publication of the Brazilian Postal Guide, we changed to the current structure of 8-digit ZIP codes.

## CEP Structure
The ZIP code consists of 8 digits, divided into two parts: the first part contains the first 5 digits, which represent the region, subregion, sector, subsector, and division. The second part contains the last 3 digits, which represent the unit, suffix, and prefix.

The CEP structure is as follows: XXXXX-XXX, where the first 5 digits are separated from the last 3 by a hyphen.

- 1º dígito: Região (0 a 9)
- 2º dígito: Sub-região
- 3º dígito: Setor
- 4º dígito: Subsetor
- 5º dígito: Divisão
- 6º dígito: Unidade
- 7º dígito: Sufixo
- 8º dígito: Sufixo

## Faixas de CEP por Estado
Each Brazilian state has a specific range of ZIP codes, which are assigned according to geographic region and population density.

Below are the ZIP code ranges for each state:

| Estado                   | Faixa de CEP                                 |
  |--------------------------|----------------------------------------------|
| Acre (AC)                | 69900-000 a 69999-999                        |    
| Alagoas (AL)             | 57000-000 a 57999-999                        |
| Amapá (AP)               | 68900-000 a 68999-999                        |
| Amazonas (AM)            | 69000-000 a 69299-999                        |
| Bahia (BA)               | 40000-000 a 48999-999                        |
| Ceará (CE)               | 60000-000 a 63999-999                        |
| Distrito Federal (DF)    | 70000-000 a 72799-999, 73000-000 a 73699-999 |
| Espírito Santo (ES)      | 29000-000 a 29999-999                        |
| Goiás (GO)               | 72800-000 a 72999-999, 73700-000 a 76799-999 |
| Maranhão (MA)            | 65000-000 a 65999-999                        |
| Mato Grosso (MT)         | 78000-000 a 78899-999                        |
| Mato Grosso do Sul (MS)  | 79000-000 a 79999-999                        |
| Minas Gerais (MG)        | 30000-000 a 39999-999                        |
| Pará (PA)                | 66000-000 a 68899-999                        |
| Paraíba (PB)             | 58000-000 a 58999-999                        |
| Paraná (PR)              | 80000-000 a 87999-999                        |
| Pernambuco (PE)          | 50000-000 a 56999-999                        |
| Piauí (PI)               | 64000-000 a 64999-999                        |
| Rio de Janeiro (RJ)      | 20000-000 a 28999-999                        |
| Rio Grande do Norte (RN) | 59000-000 a 59999-999                        |
| Rio Grande do Sul (RS)   | 90000-000 a 99999-999                        |
| Rondônia (RO)            | 76800-000 a 76999-999                        |
| Roraima (RR)             | 69300-000 a 69399-999                        |
| Santa Catarina (SC)      | 88000-000 a 89999-999                        |
| São Paulo (SP)           | 01000-000 a 19999-999                        |
| Sergipe (SE)             | 49000-000 a 49999-999                        |
| Tocantins (TO)           | 77000-000 a 77999-999                        |


## Requirements

- PHP 8.2 or higher
- Filament 4.0 or higher
- Laravel 10.0 or higher

## Installation

You can install the package via composer:

```bash
composer require rotazapp/filament-cep-input
```

Publish and run the migration file:

```bash
php artisan vendor:publish --tag=geo-data-migrations
php artisan migrate
