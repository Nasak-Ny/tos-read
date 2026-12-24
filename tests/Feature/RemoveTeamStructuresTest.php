<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('a clean install has a personal schema', function () {
    expect(Schema::getTableListing(schemaQualified: false))
        ->toContain('users', 'passkeys', 'sessions', 'password_reset_tokens')
        ->not->toContain('teams', 'team_members', 'team_invitations');

    expect(Schema::hasColumn('users', 'current_team_id'))->toBeFalse();
});

test('upgrading an existing database preserves accounts, two-factor data, and passkeys', function () {
    config(['database.connections.upgrade' => config('database.connections.sqlite')]);

    $database = DB::connection('upgrade');
    $schema = Schema::connection('upgrade');
    $migrationFiles = collect(app(Migrator::class)->getMigrationFiles(database_path('migrations')));
    $removalMigration = $migrationFiles->first(fn (string $file): bool => str_ends_with($file, '_remove_team_structures.php'));
    expect($removalMigration)->not->toBeNull();

    $legacyMigrations = $migrationFiles
        ->takeUntil($removalMigration)
        ->values()
        ->all();

    expect(Artisan::call('migrate', [
        '--database' => 'upgrade',
        '--path' => $legacyMigrations,
        '--realpath' => true,
    ]))->toBe(0);

    $teamId = $database->table('teams')->insertGetId(['name' => 'Reading group', 'slug' => 'reading-group']);
    $account = User::factory()->withTwoFactor()->raw();
    $userId = $database->table('users')->insertGetId([...$account, 'current_team_id' => $teamId]);

    $database->table('team_members')->insert(['team_id' => $teamId, 'user_id' => $userId, 'role' => 'owner']);
    $database->table('team_invitations')->insert([
        'code' => 'pending-invitation',
        'team_id' => $teamId,
        'email' => 'invitee@example.test',
        'role' => 'member',
        'invited_by' => $userId,
    ]);

    $database->table('passkeys')->insert([
        'user_id' => $userId,
        'name' => 'Existing passkey',
        'credential_id' => 'existing-credential',
        'credential' => '{"id":"existing-credential"}',
    ]);

    $userBefore = (array) $database->table('users')->find($userId);
    unset($userBefore['current_team_id']);
    $passkeyBefore = $database->table('passkeys')->where('user_id', $userId)->first();

    expect(Artisan::call('migrate', ['--database' => 'upgrade']))->toBe(0);

    expect($schema->getTableListing(schemaQualified: false))->not->toContain('teams', 'team_members', 'team_invitations');
    expect($schema->hasColumn('users', 'current_team_id'))->toBeFalse();
    expect((array) $database->table('users')->find($userId))->toEqual($userBefore);
    expect($database->table('passkeys')->where('user_id', $userId)->first())->toEqual($passkeyBefore);

    expect(Artisan::call('migrate:rollback', [
        '--database' => 'upgrade',
        '--path' => [$removalMigration],
        '--realpath' => true,
    ]))->toBe(0);

    expect($schema->getTableListing(schemaQualified: false))->toContain('teams', 'team_members', 'team_invitations');
    expect($database->table('teams')->count())->toBe(0);
    expect($database->table('users')->where('id', $userId)->value('current_team_id'))->toBeNull();
    expect($database->table('passkeys')->where('user_id', $userId)->first())->toEqual($passkeyBefore);
});
