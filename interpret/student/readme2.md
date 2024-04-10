Implementační dokumentace k 2. úloze do IPP 2023/2024  
Jméno a příjmení: Matej Olexa  
Login: xolexa03  

## Rozdelenie zdrojového kódu
- `Argument.php` Spracovávanie a ukladanie argumentov jednotlivých inštrukcií  
- `Frame.php` Implementácia jednotlivých ramcov
- `FrameManager.php` Implementácia rámcov a metódy na jednotné využívanie všetkých rámcov  
- `InputOutput.php` Spracovávanie uživateľského vstupu a výstupu  
- `Instruction.php` Jednotlivé inštrukcie  
- `InstructionFactory.php` Návrhový vzor `factory` pre inštrukcie  
- `Interpreter.php` Vstupný bod programu
- `Label.php` Implementácia návestí
- `Stack.php` Implementácia zásobniku
- `Variable.php` Implementácia premenných
- `Exception.php` Pomocná funkcia pre ukončenie programu

### Načítavanie vstupného programu
Táto čásť interpreteru sa nachádza v `Interpreter.php`, kde sa na načítanie vstupného programu používaju už preddefinované metódy. Následne sa všetky prvy s označením `instruction` uložia do pomocného poľa. Tu sa skontroluje správnosť označenia detských uzlov a pomocou statickej funkcie `createInstructionsFromXML` sa vytvorí pole inštrukcií. Toto pole inštrukcií je vyplnené prvkami triedy `Instruction`, takže každá inštrukcia si uchováva svoje argumenty, kód inštrukcie a aj poradie inštrukcie. `createInstructionsFromXML` počas svojho behu opakovane volá statickú funkciu `createArgumentsFromNodeList`, ktorá vytvára pole objektov triedy `Argument`, ktorá uchováva typ a hodnotu argumentu. Následne sa skontroluje správne poradie inštrukcií. Nakoniec sa pole `labels` naplní návestiami
