# IPPcode24 Parser and Interpreter

Built for the IPP course at the Faculty of Information Technology, Brno University of Technology (FIT BUT).

The Python parser reads IPPcode24 from standard input and emits XML. The PHP interpreter implements instruction execution, variable frames, stacks, and control flow.

```sh
python3 parse.py < program.ipp > program.xml
```

To run the interpreter, place `interpret/student/` in a copy of the FIT BUT PHP project core and use its PHP 8.3 entry point with `--source=program.xml`.
