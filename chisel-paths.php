<?php

/*
|--------------------------------------------------------------------------
| Chisel Paths
|--------------------------------------------------------------------------
|
| Framework-specific file paths consumed by the sibling chisel.php script.
| Keeping them here lets the chisel logic stay declarative and makes the
| React (TS) page/component locations easy to audit in one place.
|
*/

return [
    'app_layout' => 'resources/js/Layouts/AppLayout.tsx',
    'types' => 'resources/js/types.ts',
    'update_profile_form' => 'resources/js/Pages/Profile/Partials/UpdateProfileInformationForm.tsx',

    'teams_files' => [
        // Models, policies & actions
        'app/Models/Team.php',
        'app/Models/TeamInvitation.php',
        'app/Models/Membership.php',
        'app/Policies/TeamPolicy.php',
        'app/Actions/Jetstream/AddTeamMember.php',
        'app/Actions/Jetstream/CreateTeam.php',
        'app/Actions/Jetstream/DeleteTeam.php',
        'app/Actions/Jetstream/InviteTeamMember.php',
        'app/Actions/Jetstream/RemoveTeamMember.php',
        'app/Actions/Jetstream/UpdateTeamName.php',
        // Database
        'database/factories/TeamFactory.php',
        'database/migrations/2025_03_21_025431_create_teams_table.php',
        'database/migrations/2025_03_21_025432_create_team_user_table.php',
        'database/migrations/2025_03_21_025433_create_team_invitations_table.php',
        // Views & front-end
        'resources/views/emails/team-invitation.blade.php',
        'resources/js/Pages/Teams/Create.tsx',
        'resources/js/Pages/Teams/Show.tsx',
        'resources/js/Pages/Teams/Partials/CreateTeamForm.tsx',
        'resources/js/Pages/Teams/Partials/DeleteTeamForm.tsx',
        'resources/js/Pages/Teams/Partials/TeamMemberManager.tsx',
        'resources/js/Pages/Teams/Partials/UpdateTeamNameForm.tsx',
        // Tests
        'tests/Feature/CreateTeamTest.php',
        'tests/Feature/DeleteTeamTest.php',
        'tests/Feature/InviteTeamMemberTest.php',
        'tests/Feature/LeaveTeamTest.php',
        'tests/Feature/RemoveTeamMemberTest.php',
        'tests/Feature/UpdateTeamMemberRoleTest.php',
        'tests/Feature/UpdateTeamNameTest.php',
    ],

    // Files that call ->withPersonalTeam() but are kept regardless of the
    // teams selection — the call is stripped via replace() when teams are off.
    'teams_factory_callers' => [
        'database/seeders/DatabaseSeeder.php',
        'tests/Feature/PasswordConfirmationTest.php',
        'tests/Feature/EmailVerificationTest.php',
    ],

    'api_files' => [
        'resources/js/Pages/API/Index.tsx',
        'resources/js/Pages/API/Partials/APITokenManager.tsx',
        'database/migrations/2025_03_21_025431_create_personal_access_tokens_table.php',
        'tests/Feature/ApiTokenPermissionsTest.php',
        'tests/Feature/CreateApiTokenTest.php',
        'tests/Feature/DeleteApiTokenTest.php',
    ],

    'email_verification_files' => [
        'resources/js/Pages/Auth/VerifyEmail.tsx',
        'tests/Feature/EmailVerificationTest.php',
    ],
];
