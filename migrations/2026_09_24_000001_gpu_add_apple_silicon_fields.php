<?php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Capsule\Manager as Capsule;

class GpuAddAppleSiliconFields extends Migration
{
    private $tableName = 'gpu';

    public function up()
    {
        $capsule = new Capsule();
        $capsule::schema()->table($this->tableName, function (Blueprint $table) {
            $table->string('metal_family')->nullable();
            $table->index('metal_family');
            $table->integer('hardware_raytracing')->nullable();
            $table->index('hardware_raytracing');
            $table->integer('neural_accelerators')->nullable();
            $table->index('neural_accelerators');
            $table->integer('neural_engine_cores')->nullable();
            $table->index('neural_engine_cores');
            $table->bigInteger('max_working_set')->nullable();
        });
    }

    public function down()
    {
        $capsule = new Capsule();
        $capsule::schema()->table($this->tableName, function (Blueprint $table) {
            $table->dropColumn('metal_family');
            $table->dropColumn('hardware_raytracing');
            $table->dropColumn('neural_accelerators');
            $table->dropColumn('neural_engine_cores');
            $table->dropColumn('max_working_set');
        });
    }
}
