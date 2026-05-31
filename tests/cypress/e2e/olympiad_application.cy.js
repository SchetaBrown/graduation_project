describe('E2E: Подача заявки на олимпиаду', () => {
    const CONFIG = {
        olympiadSlug: 'web-hack-2026',
        user: {
            email: 'ivanov@gmail.com',
            password: 'password123',
        },
        timeouts: {
            default: 10000,
            redirect: 15000,
        },
    };

    const selectFirstEducationManager = () => {
        cy.get('[name="education_manager_id"]').first().click({ force: true });
        cy.get('.px-4.py-2', { timeout: CONFIG.timeouts.default }).first().should('be.visible');
        cy.get('.px-4.py-2').first().click({ force: true });
    };

    const login = () => {
        cy.get('input[type="email"]').first().type(CONFIG.user.email);
        cy.get('input[type="password"]').first().type(CONFIG.user.password);
        cy.contains('button', 'Войти').click();
        cy.url({ timeout: CONFIG.timeouts.redirect }).should('not.include', '/login');
    };

    it('Успешная подача заявки авторизованным участником', () => {
        cy.visit(`/olympiads/${CONFIG.olympiadSlug}/show`, { failOnStatusCode: false });
        cy.contains('a', /подать заявку/i, { matchCase: false }).click();
        cy.url().should('include', '/login');

        login();

        cy.visit(`/olympiads/${CONFIG.olympiadSlug}/show`);
        cy.contains('a', /подать заявку/i, { matchCase: false }).click();
        cy.url().should('include', `/olympiads/${CONFIG.olympiadSlug}/orders/create`);

        selectFirstEducationManager();
        cy.get('input[name="consent_to_processing"]').first().check({ force: true });

        cy.contains('button', /отправить/i).click();
        cy.url({ timeout: CONFIG.timeouts.redirect }).should('include', '/olympiads');
        cy.contains(/заявка.*направлена|успешно|на рассмотрении/i).should('exist');
    });
});
