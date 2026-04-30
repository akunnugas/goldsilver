<?php

namespace App\Console\Commands\Traits;

use App\Rules\UniqueWithoutTrashed;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rules\In;
use Illuminate\Validation\Rules\Unique;

trait TestMaker
{
    use ClassMaker;

    protected function makeManagementServiceTest(string $service, bool $noPagination = false): bool
    {
        $model = substr($service, 0, strlen($service) - 17); // tanpa "ManagementService"
        $class = $service . 'Test';

        $dir = base_path('tests/Service');
        $path = $dir . '/' . $class . '.php';

        if ($this->makeIsNotAllowed($path)) {
            return false;
        }

        $str = '<?php

namespace Tests\Service;

use App\Models\\' . $model . ';
use App\Services\\' . $service . ';
use Illuminate\Support\Facades\App;
use Tests\ManagementServiceTestCase;

class ' . $class . ' extends ManagementServiceTestCase
{
    protected $model = ' . $model . '::class;

    public function setUp(): void
    {
        parent::setUp();

        $this->service = App::make(' . $service . '::class);
    }';

        foreach ([
            'indexReturnCollection',
            'indexReturnPaginator',
            'storeReturnModel',
            'showReturnModel',
            'showThrowModelNotFoundException',
            'updateReturnModel',
            'updateThrowModelNotFoundException',
            'destroy',
            'destroyThrowModelNotFoundException'
        ] as $method) {
            if (empty($noPagination) && $method == 'indexReturnCollection') {
                continue;
            }

            $str .= '

    public function test_' . Str::snake($method) . '()
    {
        $this->' . $method . '();
    }';
        }

        $str .= '
}
';

        return $this->makeFile($path, $str);
    }

    protected function makeModelTest(string $model): bool
    {
        $writeCase = $this->makeModelTestCase($model);
        $writeFixture = $this->makeModelTestFixture($model);

        return $writeCase && $writeFixture;
    }

    protected function makeModelTestCase(string $model): bool
    {
        $class = $model . 'ModelTest';

        $dir = base_path('tests/Model');
        $path = $dir . '/' . $class . '.php';

        if ($this->makeIsNotAllowed($path)) {
            return false;
        }

        $str = '<?php

namespace Tests\Model;

use App\Models\\' . $model . ';
use Tests\ModelTestCase;

class ' . $class . ' extends ModelTestCase
{
    protected $model = ' . $model . '::class;
}
';

        return $this->makeFile($path, $str);
    }

    protected function makeModelTestFixture(string $model): bool
    {
        $class = $model . 'ModelTest';

        $dir = base_path('tests/Model/Fixtures');
        $path = $dir . '/' . $class . '.yml';

        if ($this->makeIsNotAllowed($path)) {
            return false;
        }

        $str = 'validDataset:
' . $this->createModelTestFixtureValid($model) . '
invalidDataset:
' . $this->createModelTestFixtureInvalid($model);

        return $this->makeFile($path, $str);
    }

    protected function createModelTestFixtureValid(string $model): string
    {
        $str = "  - case : 'valid input'
    input :";

        $fake = $this->getFakeData($model);
        foreach ($fake as $k => $v) {
            $str .= "
      " . $k . " : " . $this->getEscapedValue($v);
        }

        $str .= '
    expected : null';

        return $str;
    }

    protected function createModelTestFixtureInvalid(string $model): string
    {
        $class = '\App\Models\\' . $model;

        $str = '';
        foreach ($class::rules() as $field => $rules) {
            // skip beberapa
            $rules = array_filter($rules, function ($v) {
                return $v != 'nullable';
            });
            if (empty($rules)) {
                continue;
            }

            $str .= "#" . $field . "
";

            foreach ($rules as $rule) {
                $param = $this->getRuleProperties($rule, $field, $model);

                $str .= "  - case : '" . $field . ' ' . $param['case'] . "'
    input :";

                $fake = $this->getFakeData($model);
                foreach ($fake as $k => $v) {
                    $str .= "
      " . $k . " : " . $this->getEscapedValue($k == $field ? $param['invalid'] : $v);
                }

                if (!array_key_exists($field, $fake)) {
                    $str .= "
      " . $field . " : " . $this->getEscapedValue($param['invalid']);
                }

                $str .= "
    expected : '" . $param['expected'] . "'
";
            }
        }

        return $str;
    }

    protected function getRuleProperties(mixed $rule, string $field, string $model): array
    {
        if (is_object($rule)) {
            return $this->getObjectRuleProperties($rule, $field, $model);
        }

        $rulePart = explode(':', $rule);
        $expected = ['attribute' => $this->getAttributeValue($field, $model)];

        // nama case
        if ($rulePart[0] == 'max') {
            $case = 'max ' . $rulePart[1];
        } else {
            $case = 'is ' . $rulePart[0];
        }

        // data salah
        switch ($rulePart[0]) {
            case 'boolean':
                $invalid = 'Valid';
                break;
            case 'date':
                $invalid = 'Date';
                break;
            case 'email':
                $invalid = 'email.at.sevima.com';
                break;
            case 'integer':
                $invalid = 'A';
                break;
            case 'max':
                $invalid = Str::random($rulePart[1] + 1);
                break;
            case 'uuid':
                $invalid = Str::random(10);
                break;
            default:
                $invalid = null;
        }

        // expected
        $validation = $rulePart[0];
        if ($rulePart[0] == 'max') {
            $validation .= '.string';
            $expected['max'] = $rulePart[1];
        }

        return [
            'case' => $case,
            'invalid' => $invalid,
            'expected' => __('validation.' . $validation, $expected)
        ];
    }

    protected function getObjectRuleProperties(object $rule, string $field, string $model): array
    {
        $xrule = [];
        foreach ((array)$rule as $k => $v) {
            $xrule[substr($k, 3)] = $v;
        }

        if ($rule instanceof Exists) {
            $case = 'from ' . $xrule['table'];
            $invalid = 0;
            $validation = 'exists';
        } elseif ($rule instanceof Unique || $rule instanceof UniqueWithoutTrashed) {
            $case = 'is unique';
            $invalid = 'unique';
            $validation = 'unique';
        } elseif ($rule instanceof In) {
            $case = 'in values';
            $invalid = $xrule['values'][0] . 'x';
            $validation = 'in';
        } else {
            $name = Str::snake(basename(get_class($rule)));
            $case = 'is ' . $name;
            $invalid = Str::random(); // harusnya bukan ini
            $validation = $name;
        }

        return [
            'case' => $case,
            'invalid' => $invalid,
            'expected' => __('validation.' . $validation, ['attribute' => $this->getAttributeValue($field, $model)])
        ];
    }

    protected function getAttributeValue(string $field, string $model): string
    {
        $key = Str::snake($model) . '.' . $field;

        return Lang::has($key) ? __($key) : $field;
    }

    protected function getEscapedValue(mixed $value): string
    {
        if (!isset($value)) {
            return 'null';
        }
        if (is_bool($value)) {
            return empty($value) ? 'false' : 'true';
        }

        return "'" . $value . "'";
    }

    protected function getFakeData(string $model): array
    {
        $class = '\App\Models\\' . $model;
        $data = $class::factory()->make();

        // termasuk field hidden
        $hidden = $data->getHidden();
        if (!empty($hidden)) {
            $data->makeVisible($hidden);
        }

        return $data->toArray();
    }
}
