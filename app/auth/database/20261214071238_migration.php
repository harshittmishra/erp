<?php

use Arbor\migration\MigrationInterface;
use Arbor\database\DB;

return new class implements MigrationInterface
{
    public function up(): void
    {
        DB::schema()
            ->create('tokens', function ($table) {
                $table->string('token_id', 255)->primary();

                $table->bigInteger('user_id')->unsigned()->index();

                $table->integer('iat')->unsigned();
                $table->integer('exp')->unsigned()->index();

                $table->dateTime('revoked_at')->nullable();

                $table->foreign('user_id', 'users', 'user_id')
                    ->onDelete('CASCADE');
            })
            ->execute();
    }

    public function down(): void
    {
        DB::schema()
            ->dropIfExists('tokens')
            ->execute();
    }
};
