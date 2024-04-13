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
Táto čásť interpreteru sa nachádza v `Interpreter.php`, kde sa na načítanie vstupného programu používaju už preddefinované metódy. Následne sa všetky prvy s označením `instruction` uložia do pomocného poľa. Tu sa skontroluje správnosť označenia detských uzlov a pomocou statickej funkcie `createInstructionsFromXML` sa vytvorí pole inštrukcií. Toto pole inštrukcií je vyplnené prvkami triedy `Instruction`, takže každá inštrukcia si uchováva svoje argumenty, kód inštrukcie a aj poradie inštrukcie. `createInstructionsFromXML` počas svojho behu opakovane volá statickú funkciu `createArgumentsFromNodeList`, ktorá vytvára pole objektov triedy `Argument`, ktorá uchováva typ a hodnotu argumentu. Následne sa skontroluje správne poradie inštrukcií. Nakoniec sa pole `labels` naplní návestiami.

### Interpretácia vstupného programu
Hlavná časť - interpretácia programu sa vykonáva v cykle `while`, ktorý je spravovaný príznakom `isRunning`, interpretácia programu sa ukonči ak naše počítadlo inštrukcií prekročí celkovy počet inštrukcií. V prípade skoku `jump`, je počítadlo nastavené na číslo inštrukcie ktorá bola nastavená skokom.  
Každým cyklom sa zavolá statická funkcia bez návratovej hodnoty `InstructionFactory`(táto funkcia implementuje návrhový vzor factory), ktorá v asociatívnom poli `classDictionary` hľadá inštrukciu a v prípade úspechu, vytvorí inštanciu triedy nájdenej inštrukcie na ktorej zavolá metódu `execute()`.  
Každá inštrukcia má vlastnú triedu, ktorá je potomkom triedy `Instruction`. Metóda `execute()` slúži na interpretáciu inštrukcií. Vďaka dedičnosti z triedy `Instruction` sme schopný pristúpovať k načítaným argumentom inštrukcie.  
V prípade skokovej inštrukcie sa do triedy objektu triedy `Label` uloží skok do premennej `jump`. Po skončení funkcie `InstructionFactory` sa skontroluje táto premenná a v prípade ak nieje rovná predvolenej hodnote `null`, vykoná sa skok.

### Objektový návrh
Objektový návrh je popísaný v následujúcích kapitolách.  

![Objects](./images/diagram.svg)

#### Argumenty
Na ukladanie argumentov inštrukcií je implementována trieda `Argument`. Objekty tejto triedy majú uloženú informáciu o hodnote a typu argumentu ktorý reprezentujú.

#### Rámce
Dočasný rámec a globálny rámec je implementovaný pomocou triedy `Frame`, ktorá si ho ukladá ako pole. Tieto rámce, spolu s lokálnym rámcom, ktorý je implementovaný pomocou triedy `Stack`, sú uložené v objekte triedy `FrameManager`, vďaka ktorej môžeme jednotne pristúpovať k jednotlivým rámcom. Pomocou triedy `FrameManager` sú implementované aj metódy na prácu s premennými.

#### Inštrukcie
Každá inštrukcia má svoju vlastnú triedu implementovanú v súbore `InstructionFactory`, pomocou návrhového vzoru `Factory`. Každá trieda dedí z triedy `Instruction`, v ktorej sú uložené argumenty a inštrukcia. Následne sa v `InstructionFactory` vytvorí inštancia triedy konkrétnej inštrukcie.

#### Návestia
Návestia sú implementované v triede `Label`, ktorá si ich ukladá v asociatívnom poli, s číslom inštrukcie ktorú reprezentujú. Táto trieda má taktiež atribut triedy `Stack`, v ktorej sú uložené volania, takže v prípade inštrukcie `return` sa prevedie skok na číslo inštrukcie na vrchu tohto zásobníku. V tejto triede sa taktiež ukladá prípadny skok v premennej `jump`. V prípade skokovej inštrukcie sa táto premenná nastaví na inštrukčné číslo návestia na ktorý sa má tento skok previesť a v behu programu sa skok vykoná.

#### Zásobník
V triede `Stack` je implementovaný zásobník, využívaný na lokálny rámec, pre inštrukcie so zásobníkom a pre volania funkcií.

#### Premenné
Premenné sú implementované v triede `Variable`. Ukladanie a práca s premennými je implementovaná pomocou triedy `FrameManager`. Metódy tejto triedy si z reprezentácie premennej, napr. `GF@var` zistia rámec, v ktorom sa premenná nachádza a následná práca s premennou je už vykonána v potrebnom rámci.

