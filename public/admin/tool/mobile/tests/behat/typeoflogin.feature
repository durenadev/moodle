@tool @tool_mobile
Feature: Mobile app type of login defaults
  In order to protect logins with MFA and CAPTCHA
  As an admin
  I need the app to log in via an embedded browser unless password login is enabled

  Scenario: New sites use the embedded browser and do not offer login via the app
    Given I log in as "admin"
    When I navigate to "Plugins > Mobile app > Mobile authentication" in site administration
    Then the field "Type of login" matches value "Via an embedded browser (for SSO plugins)"
    And the "Type of login" select box should not contain "Via the app"

  Scenario: Login via the app is offered when web service password login is enabled
    Given the following config values are set as admin:
      | enablewspasswordlogin | 1 |
    And I log in as "admin"
    When I navigate to "Plugins > Mobile app > Mobile authentication" in site administration
    Then the "Type of login" select box should contain "Via the app"
