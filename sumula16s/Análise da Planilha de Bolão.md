# Análise da Planilha de Bolão

## Estrutura Identificada

### Layout da Planilha:
- **4 Canchas** (CANCHA 1, CANCHA 2, CANCHA 3, CANCHA 4)
- **10 Jogos** por sessão
- **5 jogadas** por cancha por jogo (numeradas de 1 a 20)

### Campos por Cancha:
1. **Exp** - Campo de experiência (regra especial: se não acerta 9 na primeira jogada, registra valor mas não conta na média)
2. **Jogadas 1-5** - Pontuações de cada jogada (valores de 0 a 9)
3. **Subtotal** - Soma das 5 jogadas da cancha
4. **Total** - Soma dos subtotais (CANCHA 1+2 ou CANCHA 3+4)

### Campos Finais:
- **TT** (Total Total) - Soma de todos os pontos do jogo
- **TTT** (Total Total Total) - Soma acumulada de todos os jogos
- **Média** - Média dos pontos por jogo

### Regras Identificadas:
1. Cada jogo tem 4 canchas com 5 jogadas cada
2. Campo Exp: se primeira jogada ≠ 9, registra mas não conta na média
3. Subtotal = soma das 5 jogadas da cancha
4. Total = CANCHA1+CANCHA2 e CANCHA3+CANCHA4
5. TT = soma de todos os subtotais do jogo
6. TTT = soma acumulada de TT de todos os jogos
7. Média = TTT / número de jogos jogados

### Campos Necessários no Sistema:
- Nome do jogador
- Local
- Data (automática)
- Hora (automática)
- Número do jogo (1-10)
- 4 campos Exp (um por cancha)
- 20 campos de jogadas (5 por cancha)
- Campos calculados automaticamente: subtotais, totais, TT, TTT, média

