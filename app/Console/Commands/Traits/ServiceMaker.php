<?php

namespace App\Console\Commands\Traits;

trait ServiceMaker
{
    use ClassMaker;

    protected function makeManagementService(string $model, bool $noPagination = false): string
    {
        $class = $model . 'ManagementService';

        $dir = base_path('app/Services');
        $path = $dir . '/' . $class . '.php';

        if ($this->makeIsNotAllowed($path)) {
            return $class;
        }

        $str = '<?php

namespace App\Services;

use App\Extensions\ManagementService;
use App\Models\\' . $model . ';

class ' . $class . ' extends ManagementService
{';

        if ($noPagination) {
            $str .= '
    protected $pagination = false;
';
        }

        $str .= '
    /**
     * Create a new service instance.
     *
     * @param ' . $model . ' $model
     */
    public function __construct(' . $model . ' $model)
    {
        $this->model = $model;
    }
}
';

        $this->makeFile($path, $str);

        return $class;
    }
}
