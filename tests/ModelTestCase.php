<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Yaml\Yaml;

class ModelTestCase extends TestCase
{
    use RefreshDatabase;

    protected $model;

    /**
     * @dataProvider validInputProvider
     */
    public function test_valid_input($input)
    {
        $model = $this->model::create($this->setupInputWithDependency($input));

        $this->assertDatabaseHas(
            $model->getTable(),
            // except timestamp
            Arr::except($model->attributesToArray(),  ['created_at', 'updated_at'])
        );
    }

    /**
     * @dataProvider invalidInputProvider
     */
    public function test_invalid_input($input, $expected)
    {
        $this->assertThrows(function () use ($input) {
            $this->model::create($this->setupInputWithDependency($input));
        }, ValidationException::class, $expected);
    }

    protected function validInputProvider()
    {
        return $this->getValidInput($this->getTestName() . '.yml');
    }

    protected function getValidInput($fileName)
    {
        return $this->getCasesByFixtures($fileName);
    }

    protected function invalidInputProvider()
    {
        return $this->getInvalidInput($this->getTestName() . '.yml');
    }

    protected function getInvalidInput($fileName)
    {
        return $this->getCasesByFixtures($fileName, false);
    }

    protected function setupInputWithDependency($input)
    {
        foreach ($input as $key => $value) {
            if (Str::startsWith($value, 'dependency.')) {
                // if input has dependency, create dependency
                $model = 'App\Models\\' . Str::ucfirst(str_replace('dependency.', '', $value));
                $dep = $model::factory()->create();
                $input[$key] = $dep->id;
            } elseif ($value === 'unique') {
                // if input is unique, create other
                $dep = ($this->model)::factory()->create();
                $input[$key] = $dep->$key;
            }
        }
        return $input;
    }

    protected function getCasesByFixtures($fileName, $isValid = true)
    {
        // load dataset file
        $dataset = Yaml::parseFile('tests/Model/Fixtures/' . $fileName);

        // ambil yang sesuai aja
        $caseDataset = $dataset[($isValid ? '' : 'in') . 'validDataset'];

        // wrapping untuk return
        $caseInput = [];

        // looping untuk masukin ke array
        for ($i = 0; $i < count($caseDataset); $i++) {
            $caseInput[$caseDataset[$i]['case']] = [$caseDataset[$i]['input'], $caseDataset[$i]['expected']];
        }

        return $caseInput;
    }

    protected function getTestName()
    {
        return basename(get_class($this));
    }
}
