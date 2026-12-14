<?php

use Arbor\migration\MigrationInterface;
use Arbor\database\DB;


return new class implements MigrationInterface
{
    public function up(): void
    {
        DB::schema()
            ->create('users', function ($table) {
                $table->id('user_id');

                $table->string('name', 150);
                $table->string('contact', 30)->nullable();
                $table->string('email', 255)->nullable()->index();
                $table->string('password', 255);

                $table->boolean('is_active')->default(1)->index();

                $table->dateTime('email_verified_at')->nullable();
                $table->dateTime('last_login_at')->nullable();
                $table->string('last_login_ip', 45)->nullable();

                $table->index('contact');
            })
            ->execute();

        // seeding
        DB::table('users')->insert([
            'name' => 'Harshit Mishra',
            'contact' => '8349789345',
            'email' => 'harshittmishra@gmail.com',
            'password' => password_hash('Admin@99', PASSWORD_DEFAULT),
            'is_active' => 1,
        ]);
    }

    public function down(): void
    {
        DB::schema()
            ->dropIfExists('users')
            ->execute();
    }
};
