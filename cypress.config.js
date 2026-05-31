const { defineConfig } = require('cypress');

module.exports = defineConfig({
    e2e: {
        baseUrl: 'http://localhost:8000',
        specPattern: 'tests/cypress/e2e/**/*.cy.{js,ts}',
        supportFile: 'tests/cypress/support/e2e.js',
        viewportWidth: 1280,
        viewportHeight: 720,
        screenshotOnRunFailure: true,
        video: false,

        setupNodeEvents(on, config) {
            on('task', {
                'db:clearApplications'({ email }) {
                    const { execSync } = require('child_process');
                    try {
                        execSync(`php artisan tinker --execute="
              \$u = App\\Models\\User::where('email', '${email}')->first();
              if(\$u && \$u->participant) {
                App\\Models\\OlympiadApplication::where('participant_id', \$u->participant->id)->delete();
              }
            "`, { stdio: 'ignore' });
                        return true;
                    } catch (e) {
                        console.error('DB clear error:', e);
                        return false;
                    }
                },

                'db:checkApplication'({ participant_id, olympiad_slug }) {
                    const { execSync } = require('child_process');
                    try {
                        const result = execSync(`php artisan tinker --execute="
              \$p = App\\Models\\Participant::find(${participant_id});
              \$o = App\\Models\\Olympiad::where('slug', '${olympiad_slug}')->first();
              if(\$p && \$o) {
                echo App\\Models\\OlympiadApplication::where('participant_id', \$p->id)
                  ->where('olympiad_id', \$o->id)
                  ->exists() ? 'true' : 'false';
              } else { echo 'false'; }
            "`, { encoding: 'utf-8' });
                        return result.trim() === 'true';
                    } catch (e) {
                        console.error('DB check error:', e);
                        return false;
                    }
                },
            });
        },
    },

    component: {
        devServer: {
            framework: 'vue',
            bundler: 'vite',
        },
    },
});
