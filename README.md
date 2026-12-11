# omini-ghas-demo

Repo de teste para validar CodeQL + Copilot Autofix em Python.

- app/app.py: Flask com SQL injection (/search) e XSS refletido (/hello) propositais.
- corrigido/app.py: versao corrigida (referencia do depois).

## Como testar

1. Settings > Advanced Security > CodeQL analysis > Set up > Default (Python deve aparecer) > Enable CodeQL.
2. Aguarde o scan em Actions.
3. Security > Code scanning: abra o alerta e clique em Generate fix.
