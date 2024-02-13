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
    if(isinstance(arg, list)):
        if(len(arg) != 1):
            #TODO error
            sys.exit(23)
        arg = ''.join(arg)
    
    var_re = r"^(LF|TF|GF)@[a-zA-Z_$&%*!?-][a-zA-Z0-9_$&%*!?-]*$"
    if re.match(var_re, arg):
        return ["var"]
    else:
        #TODO error
        sys.exit(23)        
        
def check_symb(arg):
    if(isinstance(arg, list)):
        if(len(arg) != 1):
            #TODO error
            sys.exit(23)
        arg = ''.join(arg)
    
    var_re = r"^(LF|TF|GF)@[a-zA-Z_$&%*!?-][a-zA-Z0-9_$&%*!?-]*$"
    bool_re = r"^bool@(true|false)$"
    string_re = r'^string@((?![\s#"\\]).|\\[0-9]{3})*$'
    nil_re = r"^nil@nil$"
    type_re = r"^(int|bool|string)$"

    if re.match(var_re, arg):
        return ["var"]
    if re.match(bool_re, arg):
        return ["bool"]
    if re.match(string_re, arg):
        return ["string"]
    if re.match(nil_re, arg):
        return ["nil"]
    if re.match(type_re, arg):
        return ["type"]
    return []
    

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
    return ["var", symbol]

def check_var_symb_symb(arg):
    if len(arg) != 3:
        #TODO error
        sys.exit(23)
    if not check_var(arg[0]):
        #TODO error
        sys.exit(23)
    symbol1 = check_symb(arg[1])
    symbol2 = check_symb(arg[2])
    if not symbol1 or not symbol2:
        #TODO error
        sys.exit(23)
    return ["var", symbol1, symbol2]

def check_zero_args(arg):
    if len(arg) != 0:
        #TODO error
        sys.exit(23)
    return []

def check_label(arg):
    label_re = r"^[a-zA-Z_$&%*!?-][a-zA-Z0-9_$&%*!?-]*$"
    if not re.match(label_re, arg):
        #TODO error
        sys.exit(23)
    return ["label"]

def check_label_sym_sym(arg):
    if len(arg) != 3:
        #TODO error
        sys.exit(23)
    if not check_label(arg[0]):
        #TODO error
        sys.exit(23)
    symbol1 = check_symb(arg[1])
    symbol2 = check_symb(arg[2])
    if not symbol1 or not symbol2:
        #TODO error
        sys.exit(23)
    return ["label", symbol1, symbol2]

def check_var_type(arg):
    if len(arg) != 2:
        #TODO error
        sys.exit(23)
    if not check_var(arg[0]):
        #TODO error
        sys.exit(23)
    if not check_symb(arg[1]):
        #TODO error
        sys.exit(23)
    return ["var", "type"]


Instructions = {
    "MOVE": check_varsymbol,
    "CREATEFRAME": check_zero_args,
    "PUSHFRAME": check_zero_args,
    "POPFRAME": check_zero_args,
    "DEFVAR":  check_var,
    "CALL": check_label,
    "RETURN": check_zero_args,
    "PUSHS": check_symb,
    "POPS": check_var,
    "ADD": check_var_symb_symb,
    "SUB": check_var_symb_symb,
    "MUL": check_var_symb_symb,
    "IDIV": check_var_symb_symb,
    "LT": check_var_symb_symb,
    "GT": check_var_symb_symb,
    "EQ": check_var_symb_symb,
    "AND": check_var_symb_symb,
    "OR": check_var_symb_symb,
    "NOT": check_varsymbol,
    "INT2CHAR": check_varsymbol,
    "STRI2INT": check_var_symb_symb,
    "READ": check_var_type,
    "WRITE": check_symb,
    "CONCAT": check_var_symb_symb,
    "STRLEN": check_varsymbol,
    "GETCHAR": check_var_symb_symb,
    "SETCHAR": check_var_symb_symb,
    "TYPE": check_varsymbol,
    "LABEL": check_label,
    "JUMP": check_label,
    "JUMPIFEQ": check_label_sym_sym,
    "JUMPIFNEQ": check_label_sym_sym,
    "EXIT": check_symb,
    "DPRINT": check_symb,
    "BREAK": check_zero_args,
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

        arguments = Instructions[opcode](args)

        for i in range(len(arguments)):
            arg = ET.SubElement(instruction, "arg" + str(i+1))
            arg.set("type", arguments[i])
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

