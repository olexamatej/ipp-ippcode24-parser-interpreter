import sys
import xml.etree.ElementTree as ET
import xml.dom.minidom
import re

def get_line():
    for line in sys.stdin:
        stripped_line = line.split("#")[0].strip()
        if stripped_line and stripped_line[0] != "#":
            return stripped_line

def check_header():
    line = get_line()
    if line != ".IPPcode24":
        #TODO error
        sys.exit(21)


def check_var(arg):
    var_re = r"^(LF|TF|GF)@[a-zA-Z_$&%*!?-][a-zA-Z0-9_$&%*!?-]*$"
    if re.match(var_re, arg):
        return True
    else:
        return False

def check_symb(arg):
    var_re = r"^(LF|TF|GF)@[a-zA-Z_$&%*!?-][a-zA-Z0-9_$&%*!?-]*$"
    bool_re = r"^bool@(true|false)$"
    string_re = r'^string@((?![\s#"\\]).|\\[0-9]{3})*$'
    nil_re = r"^nil@nil$"
    type_re = r"^(int|bool|string)$"
    label_re = r"^[a-zA-Z_$&%*!?-][a-zA-Z0-9_$&%*!?-]*$"

    if re.match(var_re, arg):
        return "var"
    if re.match(bool_re, arg):
        return "bool"
    if re.match(string_re, arg):
        return "string"
    if re.match(nil_re, arg):
        return "nil"
    if re.match(type_re, arg):
        return "type"
    if re.match(label_re, arg):
        return "label"
    return False

def check_varsymbol(arg):
    if len(arg) != 2:
        #TODO error
        sys.exit(23)
    if not check_var(arg[0]):
        #TODO error
        sys.exit(23)
    symbol = check_symb(arg[1])    
    if not symbol:
        #TODO error
        sys.exit(23)
    return symbol

def check_zero_args(arg):
    if len(arg) != 0:
        #TODO error
        sys.exit(23)

Instructions = {
    "MOVE": check_varsymbol,
    "CREATEFRAME": check_zero_args,
    "PUSHFRAME": check_zero_args,
    "POPFRAME": check_zero_args,
    "DEFVAR": "var",
    "CALL": "label",
    "RETURN": check_zero_args,
    "PUSHS": "symb",
    "POPS": "var",
    "ADD": "var symb symb",
    "SUB": "var symb symb",
    "MUL": "var symb symb",
    "IDIV": "var symb symb",
    "LT": "var symb symb",
    "GT": "var symb symb",
    "EQ": "var symb symb",
    "AND": "var symb symb",
    "OR": "var symb symb",
    "NOT": check_varsymbol,
    "INT2CHAR": check_varsymbol,
    "STRI2INT": "var symb symb",
    "READ": "var type",
    "WRITE": "symb",
    "CONCAT": "var symb symb",
    "STRLEN": check_varsymbol,
    "GETCHAR": "var symb symb",
    "SETCHAR": "var symb symb",
    "TYPE": check_varsymbol,
    "LABEL": "label",
    "JUMP": "label",
    "JUMPIFEQ": "label symb symb",
    "JUMPIFNEQ": "label symb symb",
    "EXIT": "symb",
    "DPRINT": "symb",
    "BREAK": check_zero_args
}


def create_xml_tree():
    root = ET.Element("program")
    root.set("language", "IPPcode24")
    order = 1
    line = get_line()
    while line:
        parts = line.split()
        opcode = parts[0]
        args = parts[1:]
        print(opcode)        

        instruction = ET.SubElement(root, "instruction")
        instruction.set("order", str(order))
        instruction.set("opcode", opcode)

        Instructions[opcode](args)

        for i in range(len(args)):
            arg = ET.SubElement(instruction, "arg" + str(i+1))
            arg.set("type", "var")
            arg.text = args[i]

        line = get_line()
        order += 1

    return root    



def main():
    check_header()


    root = create_xml_tree()

    dom = xml.dom.minidom.parseString(ET.tostring(root))
    print(dom.toprettyxml())


if __name__ == "__main__":
    main()

